<?php

declare(strict_types=1);

namespace Tests\Feature\Access;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class HealthcareDiscoveryTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const PATH = '/api/v1/discovery';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
        $this->createScenario();
    }

    public function test_a_visitor_finds_only_approved_providers(): void
    {
        $doctor = $this->enrollDoctor();
        $this->signOut();
        $this->getJson(self::PATH.'/professionals')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/organizations')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/organizations/clinic/green')->assertNotFound();
        $this->getJson(self::PATH."/professionals/physician/{$doctor->slug}")->assertNotFound();
        $this->getJson(self::PATH.'?q=green')->assertOk()->assertJsonPath('meta.total', 0);

        $this->approveAll();
        $this->signOut();
        $this->getJson(self::PATH.'/professionals?q=dora&profession=physician&specialty=cardiology')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Dr. Dora')->assertJsonPath('data.0.specialties.0.slug', 'cardiology');
        $this->getJson(self::PATH.'/professionals?specialty=neurology')->assertOk()->assertJsonPath('meta.total', 0);
        $body = $this->getJson(self::PATH."/professionals/physician/{$doctor->slug}")->assertOk()->json();
        $this->assertSame(['id', 'name', 'professionCode', 'slug', 'specialties', 'verified', 'nextAvailableAt', 'bio', 'qualificationsSummary', 'practiceSinceYear', 'publicGender', 'photoUrl', 'availableTimes'], array_keys($body));
        $this->getJson(self::PATH."/professionals/nurse/{$doctor->slug}")->assertNotFound();

        $this->getJson(self::PATH.'/organizations?district=dhaka&organizationType=clinic')->assertOk()->assertJsonPath('data.0.slug', 'green');
        $this->getJson(self::PATH.'/organizations?district=Khulna')->assertOk()->assertJsonPath('meta.total', 0);
        $organization = $this->getJson(self::PATH.'/organizations/clinic/green')->assertOk()->assertJsonPath('facilities.0.name', 'Main')->json();
        $this->assertSame(HealthcareOrganization::query()->sole()->id, $organization['id']);
        $this->assertSame(['id', 'name', 'organizationType', 'slug', 'summary', 'logoUrl', 'coverUrl', 'facilities'], array_keys($organization));
        $this->assertNull($organization['logoUrl']);
    }

    public function test_one_search_covers_every_category(): void
    {
        $this->enrollDoctor();
        $this->publishPackage();
        $this->signOut();

        $all = $this->getJson(self::PATH.'?perPage=50')->assertOk()->json();
        $this->assertSame(['organizations', 'packages', 'professionals', 'services', 'specialties', 'tests'],
            collect($all['data'])->pluck('category')->unique()->sort()->values()->all());
        $this->assertSame($all['meta']['total'], count($all['data']));
        $first = $this->getJson(self::PATH.'?perPage=10&page=1')->json('data');
        $second = $this->getJson(self::PATH.'?perPage=10&page=2')->json('data');
        $this->assertSame(array_slice($all['data'], 0, 20), [...$first, ...$second]);
        $this->getJson(self::PATH.'?sort=-name')->assertOk()->assertJsonPath('data.0.title', last($all['data'])['title']);

        $this->getJson(self::PATH.'?q=GREEN')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.category', 'organizations')->assertJsonPath('data.0.type', 'clinic')->assertJsonPath('data.0.slug', 'green');
        $this->getJson(self::PATH.'?q=outpatient&category=services')->assertOk()->assertJsonPath('meta.total', 2);
        $this->getJson(self::PATH.'?q=%25')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'?category=patients')->assertUnprocessable();
    }

    public function test_a_visitor_sees_only_free_future_times(): void
    {
        $doctor = $this->enrollDoctor();
        $this->approveAll();
        $this->signOut();
        $this->travelTo(Carbon::parse('2026-12-20 03:00:00', 'UTC'));
        $this->getJson(self::PATH.'/professionals?available=week')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals')->assertOk()
            ->assertJsonPath('data.0.verified', true)->assertJsonPath('data.0.nextAvailableAt', null);

        $this->slot($doctor, '2026-12-19 10:00:00');
        $this->slot($doctor, '2026-12-20 04:00:00', available: false);
        $this->slot($doctor, '2026-12-22 05:30:00');
        $this->slot($doctor, '2026-12-20 08:00:00');

        $this->getJson(self::PATH.'/professionals?available=today&sort=soonest')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.nextAvailableAt', '2026-12-20T08:00:00Z');
        $this->getJson(self::PATH."/professionals/physician/{$doctor->slug}")->assertOk()
            ->assertJsonPath('availableTimes', ['2026-12-20T08:00:00Z', '2026-12-22T05:30:00Z']);

        DB::table('schedules')->where('starts_at', '2026-12-20 08:00:00')->update(['available' => false]);
        $this->getJson(self::PATH.'/professionals?available=today')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals?available=week')->assertOk()->assertJsonPath('data.0.nextAvailableAt', '2026-12-22T05:30:00Z');
        $this->getJson(self::PATH.'/professionals?available=month')->assertUnprocessable();
    }

    public function test_lists_sort_and_hide_retired_entries(): void
    {
        HealthcareService::query()->where('code', 'VACCINATION')->update(['status' => 'inactive']);
        $this->signOut();
        $this->getJson(self::PATH.'/services?sort=-name')->assertOk()->assertJsonPath('data.0.name', 'Teleconsultation');
        $this->getJson(self::PATH.'/services/vaccination')->assertNotFound();
        $this->getJson(self::PATH.'?q=vaccination')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/services/teleconsultation')->assertOk()->assertJsonMissingPath('status');
        $this->getJson(self::PATH.'/tests/lipid-profile')->assertOk()->assertJsonPath('specimenType', 'Blood');
        $this->getJson(self::PATH.'/specialties/cardiology')->assertOk()->assertJsonPath('name', 'Cardiology');
        $this->getJson(self::PATH.'/services?sort=created_at')->assertUnprocessable();
    }

    public function test_packages_are_public_only_while_their_provider_is_approved(): void
    {
        $slug = $this->publishPackage();
        $this->signOut();
        $body = $this->getJson(self::PATH."/packages/{$slug}")->assertOk()
            ->assertJsonPath('price', ['amount' => '1500.50', 'currency' => 'BDT'])
            ->assertJsonPath('provider', ['kind' => 'organization', 'name' => 'Green Clinic', 'type' => 'clinic', 'slug' => 'green'])->json();
        $this->assertSame(['id', 'name', 'slug', 'price', 'provider', 'items'], array_keys($body));

        $this->as($this->admin)->postJson("/api/v1/platform/organizations/{$this->org}/suspend", ['reasonCode' => 'policy_violation'])->assertOk();
        $this->signOut();
        $this->getJson(self::PATH."/packages/{$slug}")->assertNotFound();
        $this->getJson(self::PATH.'/packages')->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_visitors_get_no_session(): void
    {
        $this->signOut();
        $this->assertSame([], $this->getJson(self::PATH)->assertOk()->headers->getCookies());
    }

    private function enrollDoctor(): Professional
    {
        $this->as($this->outsider)->postJson('/api/v1/onboarding/professional', [
            'publicName' => 'Dr. Dora', 'professionCode' => 'physician',
            'credential' => ['issuer' => 'BMDC', 'credentialType' => 'medical_license', 'identifier' => 'SYNTH-9'],
        ])->assertCreated();
        $doctor = Professional::query()->sole();
        $doctor->specialties()->sync([Specialty::query()->where('code', 'CARDIOLOGY')->sole()->id]);
        $this->as($this->owner)->postJson('/api/v1/healthcare-facilities', [
            'healthcareOrganizationId' => HealthcareOrganization::query()->sole()->id, 'name' => 'Main', 'district' => 'Dhaka',
        ])->assertCreated();

        return $doctor;
    }

    private function slot(Professional $doctor, string $startsAt, bool $available = true): void
    {
        DB::table('schedules')->insert(['id' => (string) Str::uuid(), 'workspace_id' => $this->workspace, 'professional_id' => $doctor->id,
            'starts_at' => $startsAt, 'available' => $available, 'created_at' => now(), 'updated_at' => now()]);
    }

    private function publishPackage(): string
    {
        $this->approveAll();
        $package = $this->as($this->owner)->postJson('/api/v1/healthcare-packages', [
            'workspaceId' => $this->workspace, 'name' => 'Heart Check', 'price' => ['amount' => '1500.5', 'currency' => 'BDT'],
            'items' => [['testId' => DiagnosticTest::query()->where('code', 'ECG')->sole()->id]],
        ])->assertCreated()->json();
        $this->patchJson("/api/v1/healthcare-packages/{$package['id']}", ['publicationStatus' => 'published', 'version' => 1])->assertOk();

        return $package['slug'];
    }

    private function approveAll(): void
    {
        $this->as($this->admin);
        foreach (VerificationRequest::query()->where('status', 'submitted')->pluck('id') as $id) {
            $this->postJson("/api/v1/verification-requests/{$id}/approve", ['reasonCode' => 'verified_synthetic'])->assertOk();
        }
    }

    private function signOut(): void
    {
        $this->app['auth']->forgetGuards();
    }
}
