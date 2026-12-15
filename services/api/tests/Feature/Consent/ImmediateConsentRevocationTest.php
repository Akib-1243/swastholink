<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Access must stop on the very next request, whatever ends it. */
final class ImmediateConsentRevocationTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/patient-records';

    private string $consent;

    private string $record;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->consent = $this->grant([['recordKind' => 'observation', 'action' => 'read'], ['recordKind' => 'observation', 'action' => 'write'],
            ['recordKind' => 'diagnosis', 'action' => 'write']])->assertCreated()->json('id');
        $this->record = $this->writeRecord()->assertCreated()->json('id');
        $this->assertDoctorCanRead(true);
    }

    public function test_revocation_stops_reading_and_writing(): void
    {
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->assertDoctorCanRead(false);
        $this->writeRecord(eventAt: '2026-01-03T09:00:00Z')->assertForbidden();
        $this->postJson(self::PATH."/{$this->record}/amendments", ['reasonCode' => 'duplicate', 'enteredInError' => true, 'version' => 1])->assertNotFound();
        $this->as($this->patientUser)->getJson(self::PATH."/{$this->record}")->assertOk();
    }

    public function test_expiry_stops_access(): void
    {
        $this->travel(31)->days();
        $this->assertDoctorCanRead(false);
    }

    public function test_an_expired_licence_stops_access(): void
    {
        ProfessionalCredential::query()->where('professional_id', $this->doctorId)->update(['expires_on' => today()->subDay()]);
        $this->assertDoctorCanRead(false);
    }

    public function test_leaving_the_workspace_stops_access(): void
    {
        Membership::query()->whereKey($this->membership)->update(['status' => 'suspended']);
        $this->assertDoctorCanRead(false);
    }

    public function test_a_suspended_organization_stops_access(): void
    {
        Organization::query()->whereKey($this->org)->update(['status' => 'suspended']);
        $this->assertDoctorCanRead(false);
    }

    public function test_consent_covers_only_its_kinds_records_and_recipient(): void
    {
        $diagnosis = $this->writeRecord('diagnosis')->assertCreated()->json('id');
        $this->getJson(self::PATH."/{$diagnosis}")->assertNotFound();
        $this->writeRecord('prescription')->assertForbidden();
        foreach ([$this->rival, $this->owner, $this->admin] as $stranger) {
            $this->as($stranger)->getJson(self::PATH."/{$this->record}")->assertNotFound();
            $this->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 0);
        }

        // One single record for one single professional.
        $second = $this->writeRecord(eventAt: '2026-01-05T09:00:00Z')->assertCreated()->json('id');
        $this->grant([['recordId' => $second, 'action' => 'read']], ['recipientWorkspaceId' => '', 'recipientProfessionalId' => $this->rivalId])->assertCreated();
        $this->as($this->rival)->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $second);
        $this->getJson(self::PATH."/{$this->record}")->assertNotFound();
        $this->postJson(self::PATH, ['patientId' => $this->patient, 'workspaceId' => $this->rivalWorkspace, 'recordKind' => 'observation', 'eventAt' => '2026-01-06T09:00:00Z'])->assertForbidden();
    }

    public function test_a_consent_that_has_not_started_gives_nothing(): void
    {
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->grant([['recordKind' => 'observation', 'action' => 'read']], ['validFrom' => now()->addDay()->toIso8601ZuluString()])->assertCreated();
        $this->assertDoctorCanRead(false);
        $this->travel(2)->days();
        $this->assertDoctorCanRead(true);
    }

    private function assertDoctorCanRead(bool $allowed): void
    {
        $this->as($this->doctor)->getJson(self::PATH."/{$this->record}")->assertStatus($allowed ? 200 : 404);
        $this->getJson(self::PATH."?patientId={$this->patient}")->assertOk()->assertJsonPath('meta.total', $allowed ? 1 : 0);
    }
}
