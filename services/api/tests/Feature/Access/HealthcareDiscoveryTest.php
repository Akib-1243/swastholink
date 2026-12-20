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
        $this->assertSame(['id', 'name', 'professionCode', 'slug', 'specialties', 'verified', 'nextAvailableAt', 'bio', 'qualificationsSummary', 'practiceSinceYear', 'publicGender', 'photoUrl', 'languages', 'feeFrom', 'visitModes', 'practices', 'availableTimes'], array_keys($body));
        $this->getJson(self::PATH."/professionals/nurse/{$doctor->slug}")->assertNotFound();

        $this->getJson(self::PATH.'/organizations?district=dhaka&organizationType=clinic')->assertOk()->assertJsonPath('data.0.slug', 'green');
        $this->getJson(self::PATH.'/organizations?district=Khulna')->assertOk()->assertJsonPath('meta.total', 0);
        $organization = $this->getJson(self::PATH.'/organizations/clinic/green')->assertOk()->assertJsonPath('facilities.0.name', 'Main')->json();
        $this->assertSame(HealthcareOrganization::query()->sole()->id, $organization['id']);
        $this->assertSame(['id', 'name', 'organizationType', 'slug', 'summary', 'logoUrl', 'coverUrl', 'emergency', 'departments', 'openNow', 'distanceKm', 'facilities'], array_keys($organization));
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

    public function test_a_visitor_sees_where_and_how_a_professional_works(): void
    {
        $doctor = $this->enrollDoctor();
        $this->approveAll();
        $doctor->forceFill(['public_gender' => 'female'])->save();
        $main = DB::table('healthcare_facilities')->where('name', 'Main')->value('id');
        $this->plan($doctor, 'in_person', 120000, $main);
        $this->plan($doctor, 'video', 80000);
        $this->plan($doctor, 'home', 50000, status: 'paused');
        $this->signOut();

        $card = $this->getJson(self::PATH.'/professionals')->assertOk()->json('data.0');
        $this->assertSame(['amount' => '800.00', 'currency' => 'BDT'], $card['feeFrom']);
        $this->assertSame(['in_person', 'video'], $card['visitModes']);
        $this->assertSame([
            ['place' => null, 'visitMode' => 'video', 'fee' => ['amount' => '800.00', 'currency' => 'BDT'], 'followUpFee' => null],
            ['place' => ['name' => 'Main', 'address' => null, 'city' => null, 'district' => 'Dhaka'], 'visitMode' => 'in_person', 'fee' => ['amount' => '1200.00', 'currency' => 'BDT'], 'followUpFee' => null],
        ], $card['practices']);
        $this->assertSame([], $card['languages']);

        $this->getJson(self::PATH.'/professionals?visitMode=video&gender=female&feeMax=800')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson(self::PATH.'/professionals?visitMode=in_person&feeMax=1000')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals?visitMode=home')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals?district=DHAKA')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson(self::PATH.'/professionals?district=Khulna')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals?gender=male')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/professionals?gender=other')->assertUnprocessable();
        $this->getJson(self::PATH.'/professionals?feeMax=-1')->assertUnprocessable();

        DB::table('healthcare_facilities')->where('id', $main)->update(['status' => 'inactive']);
        $this->getJson(self::PATH."/professionals/physician/{$doctor->slug}")->assertOk()
            ->assertJsonPath('visitModes', ['video'])->assertJsonCount(1, 'practices');
    }

    public function test_a_visitor_finds_open_emergency_places_near_them(): void
    {
        $this->enrollDoctor();
        $this->approveAll();
        $organization = HealthcareOrganization::query()->sole();
        $main = DB::table('healthcare_facilities')->where('name', 'Main')->value('id');
        $this->as($this->owner)->patchJson("/api/v1/healthcare-facilities/{$main}", [
            'version' => 1, 'phone' => '+880 2 5555 0101', 'latitude' => 23.7465, 'longitude' => 90.3760,
            'openingHours' => [['weekday' => 0, 'opens' => '09:00', 'closes' => '17:00']],
        ])->assertOk()->assertJsonPath('openingHours.0.closes', '17:00')->assertJsonPath('open24Hours', false);
        $this->patchJson("/api/v1/healthcare-facilities/{$main}", [
            'version' => 2, 'openingHours' => [['weekday' => 0, 'opens' => '17:00', 'closes' => '09:00']],
        ])->assertUnprocessable()->assertJsonValidationErrors('openingHours.0.closes');
        DB::table('departments')->insert(['id' => (string) Str::uuid(), 'organization_id' => $organization->organization_id, 'name' => 'Cardiology', 'code' => 'CARD', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
        $this->signOut();

        // Sunday 10:00 in Dhaka.
        $this->travelTo(Carbon::parse('2026-12-20 10:00:00', 'Asia/Dhaka'));
        $card = $this->getJson(self::PATH.'/organizations?openNow=1&sort=nearest&lat=23.7808&lng=90.4067')->assertOk()
            ->assertJsonPath('meta.total', 1)->json('data.0');
        $this->assertSame(['Cardiology'], $card['departments']);
        $this->assertTrue($card['openNow']);
        $this->assertFalse($card['emergency']);
        $this->assertEqualsWithDelta(4.9, $card['distanceKm'], 0.3);
        $this->assertSame('+880 2 5555 0101', $card['facilities'][0]['phone']);
        $this->getJson(self::PATH.'/organizations?emergency=1')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/organizations?lat=23.7')->assertUnprocessable();

        $this->travelTo(Carbon::parse('2026-12-20 18:00:00', 'Asia/Dhaka'));
        $this->getJson(self::PATH.'/organizations?openNow=1')->assertOk()->assertJsonPath('meta.total', 0);
        DB::table('healthcare_facilities')->where('id', $main)->update(['open_24_hours' => true, 'opening_hours' => null]);
        DB::table('institutional_profiles')->insert(['id' => (string) Str::uuid(), 'organization_id' => $organization->organization_id, 'institution_code' => 'SYNTH-1',
            'ownership' => 'private', 'emergency_available' => true, 'status' => 'active', 'created_at' => now(), 'updated_at' => now()]);
        $this->getJson(self::PATH.'/organizations?openNow=1&emergency=1')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.emergency', true)->assertJsonPath('data.0.distanceKm', null);
    }

    public function test_a_lab_offers_a_test_with_price_and_home_collection(): void
    {
        $this->enrollDoctor();
        $this->approveAll();
        $lipid = DiagnosticTest::query()->where('slug', 'lipid-profile')->sole();
        $main = DB::table('healthcare_facilities')->where('name', 'Main')->value('id');

        $this->as($this->outsider)->postJson('/api/v1/test-offerings', ['workspaceId' => $this->workspace, 'testId' => $lipid->id])->assertForbidden();
        $this->as($this->owner)->postJson('/api/v1/test-offerings', ['workspaceId' => $this->workspace, 'testId' => $lipid->id, 'facilityId' => (string) Str::uuid()])
            ->assertUnprocessable()->assertJsonValidationErrors('facilityId');
        $offering = $this->postJson('/api/v1/test-offerings', [
            'workspaceId' => $this->workspace, 'testId' => $lipid->id, 'facilityId' => $main, 'turnaroundHours' => 24,
            'preparation' => 'Fast for 10 hours.', 'homeCollection' => true, 'price' => ['amount' => '900', 'currency' => 'BDT'],
        ])->assertCreated()->assertJsonPath('price', ['amount' => '900.00', 'currency' => 'BDT'])->assertJsonPath('publicationStatus', 'draft')->json();
        $this->postJson('/api/v1/test-offerings', ['workspaceId' => $this->workspace, 'testId' => $lipid->id, 'facilityId' => $main])
            ->assertUnprocessable()->assertJsonValidationErrors('testId');

        $this->signOut();
        $this->getJson(self::PATH.'/tests/lipid-profile')->assertOk()->assertJsonPath('offerings', []);

        $this->as($this->owner)->patchJson("/api/v1/test-offerings/{$offering['id']}", [
            'version' => 1, 'publicationStatus' => 'published', 'price' => ['amount' => '850.5', 'currency' => 'BDT'],
        ])->assertOk()->assertJsonPath('price.amount', '850.50');
        $this->assertSame(2, DB::table('service_prices')->where('test_offering_id', $offering['id'])->count());
        $this->signOut();

        $test = $this->getJson(self::PATH.'/tests/lipid-profile')->assertOk()
            ->assertJsonPath('priceFrom', ['amount' => '850.50', 'currency' => 'BDT'])->assertJsonPath('homeCollection', true)
            ->assertJsonPath('fastestTurnaroundHours', 24)->assertJsonPath('offerings.0.provider.slug', 'green')
            ->assertJsonPath('offerings.0.place.name', 'Main')->assertJsonPath('offerings.0.preparation', 'Fast for 10 hours.')->json();
        $this->assertSame(['id', 'name', 'slug', 'specimenType', 'isImaging', 'preparation', 'priceFrom', 'fastestTurnaroundHours', 'homeCollection', 'offerings'], array_keys($test));
        $this->getJson(self::PATH.'/tests?homeCollection=1')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.slug', 'lipid-profile');
        $this->getJson(self::PATH.'/tests?kind=blood&q=lipid')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson(self::PATH.'/tests?kind=imaging&q=lipid')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/tests?kind=hair')->assertUnprocessable();

        DB::table('healthcare_facilities')->where('id', $main)->update(['status' => 'inactive']);
        $this->getJson(self::PATH.'/tests?homeCollection=1')->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_a_visitor_sees_who_offers_a_service_and_who_a_package_suits(): void
    {
        $this->enrollDoctor();
        $this->approveAll();
        $service = HealthcareService::query()->where('slug', 'teleconsultation')->sole();
        $offering = $this->as($this->owner)->postJson('/api/v1/healthcare-access/offerings', [
            'serviceId' => $service->id, 'workspaceId' => $this->workspace, 'delivery' => 'video', 'durationMinutes' => 20,
            'priceMinor' => 50000, 'currency' => 'BDT', 'description' => 'A video visit.',
        ])->assertCreated()->json();
        $this->signOut();
        $this->getJson(self::PATH.'/services/teleconsultation')->assertOk()->assertJsonPath('offerings', []);

        $this->as($this->owner)->patchJson("/api/v1/healthcare-access/offerings/{$offering['id']}", ['version' => $offering['version'], 'publicationStatus' => 'published'])->assertOk();
        $this->signOut();
        $this->getJson(self::PATH.'/services/teleconsultation')->assertOk()
            ->assertJsonPath('priceFrom', ['amount' => '500.00', 'currency' => 'BDT'])->assertJsonPath('deliveries', ['video'])
            ->assertJsonPath('offerings.0.provider.slug', 'green')->assertJsonPath('offerings.0.durationMinutes', 20)->assertJsonPath('offerings.0.place', null);
        $this->getJson(self::PATH.'/services?delivery=video')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson(self::PATH.'/services?delivery=home')->assertOk()->assertJsonPath('meta.total', 0);

        $slug = $this->publishPackage();
        $id = DB::table('healthcare_packages')->where('slug', $slug)->value('id');
        $this->as($this->owner)->patchJson("/api/v1/healthcare-packages/{$id}", [
            'version' => 2, 'summary' => 'For women over 30.', 'genderRule' => 'female', 'ageMinYears' => 30, 'homeCollection' => true,
            'compareAt' => ['amount' => '2000', 'currency' => 'BDT'],
        ])->assertOk()->assertJsonPath('compareAt.amount', '2000.00');
        $this->patchJson("/api/v1/healthcare-packages/{$id}", ['version' => 3, 'ageMinYears' => 50, 'ageMaxYears' => 40])->assertUnprocessable();
        $this->signOut();
        $this->getJson(self::PATH.'/packages?gender=female&age=35&homeCollection=1')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.summary', 'For women over 30.');
        $this->getJson(self::PATH.'/packages?gender=male')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/packages?age=25')->assertOk()->assertJsonPath('meta.total', 0);
    }

    public function test_lists_sort_and_hide_retired_entries(): void
    {
        HealthcareService::query()->where('code', 'VACCINATION')->update(['status' => 'inactive']);
        $this->signOut();
        $this->getJson(self::PATH.'/services?sort=-name')->assertOk()->assertJsonPath('data.0.name', 'Teleconsultation');
        $this->getJson(self::PATH.'/services/vaccination')->assertNotFound();
        $this->getJson(self::PATH.'?q=vaccination')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/services/teleconsultation')->assertOk()->assertJsonMissingPath('status');
        $this->getJson(self::PATH.'/tests/lipid-profile')->assertOk()->assertJsonPath('specimenType', 'Blood')->assertJsonPath('offerings', []);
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
        $this->assertSame(['id', 'name', 'slug', 'price', 'compareAt', 'summary', 'description', 'genderRule', 'ageMinYears', 'ageMaxYears', 'validityDays', 'homeCollection', 'provider', 'items'], array_keys($body));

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

    private function plan(Professional $doctor, string $mode, ?int $feeMinor, ?string $facilityId = null, string $status = 'active'): void
    {
        DB::table('schedules')->insert(['id' => (string) Str::uuid(), 'workspace_id' => $this->workspace, 'professional_id' => $doctor->id,
            'starts_at' => now(), 'available' => false, 'is_plan' => true, 'facility_id' => $facilityId, 'visit_mode' => $mode,
            'plan_status' => $status, 'fee_minor' => $feeMinor, 'currency' => 'BDT', 'created_at' => now(), 'updated_at' => now()]);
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
