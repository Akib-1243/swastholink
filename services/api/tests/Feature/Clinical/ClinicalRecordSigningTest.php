<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordSignature;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Clinical record signing (Slice 4): who signs, what is kept, and what is refused. */
final class ClinicalRecordSigningTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([['recordKind' => 'observation', 'action' => 'read'], ['recordKind' => 'observation', 'action' => 'write']])->assertCreated();
    }

    /**
     * A written observation record: [record id, observation entry id].
     *
     * @return array{0: string, 1: string}
     */
    private function writeObservation(): array
    {
        $entry = $this->as($this->doctor)->postJson('/api/v1/observations', [
            'patientId' => $this->patient, 'workspaceId' => $this->workspace, 'eventAt' => '2026-01-02T09:00:00Z',
            'display' => 'Body temperature', 'valueKind' => 'numeric', 'value' => '37.2', 'unit' => '°C', 'unitCode' => 'Cel',
        ])->assertCreated()->assertJson(['record' => ['recordKind' => 'observation', 'hasContent' => true, 'status' => 'final']]);

        return [(string) $entry->json('record.id'), (string) $entry->json('id')];
    }

    public function test_a_clinician_signs_the_current_version_and_the_signature_keeps_who_when_and_the_hash(): void
    {
        [$recordId] = $this->writeObservation();

        $signed = $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertCreated()
            ->assertJson(['recordId' => $recordId, 'recordVersion' => 1, 'signedBy' => ['name' => 'Dr. Max Member']])
            ->json();

        $this->assertSame(64, strlen($signed['contentHash']));
        $this->assertNotEmpty($signed['signedAt']);

        $this->as($this->doctor)->getJson("/api/v1/patient-records/{$recordId}")->assertOk()->assertJsonPath('version', 2);

        $event = AuditEvent::query()->where('action', 'clinical.record.sign')->where('target_id', $recordId)->sole();
        $this->assertSame($this->doctor->id, $event->actor_user_id);
        $this->assertSame($this->workspace, $event->workspace_id);
    }

    public function test_signing_the_same_version_twice_returns_the_first_signature_once(): void
    {
        [$recordId] = $this->writeObservation();

        $first = $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertCreated()->json('id');
        $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertOk()->assertJsonPath('id', $first);

        $this->assertSame(1, ClinicalRecordSignature::query()->where('record_id', $recordId)->count());
        $this->assertSame(1, AuditEvent::query()->where('action', 'clinical.record.sign')->where('target_id', $recordId)->count());
    }

    public function test_an_empty_stale_or_entered_in_error_record_is_refused(): void
    {
        $empty = $this->as($this->doctor)->postJson('/api/v1/patient-records', ['patientId' => $this->patient, 'workspaceId' => $this->workspace,
            'recordKind' => 'observation', 'eventAt' => '2026-01-03T09:00:00Z'])->assertCreated();
        $this->postJson("/api/v1/patient-records/{$empty->json('id')}/sign", ['version' => 1])->assertStatus(409);

        [$recordId, $entryId] = $this->writeObservation();
        $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 9])->assertStatus(409);
        $this->postJson("/api/v1/patient-records/{$recordId}/sign", [])->assertUnprocessable();

        $this->postJson("/api/v1/observations/{$entryId}/amendments", ['version' => 1, 'reasonCode' => 'duplicate', 'enteredInError' => true])->assertOk();
        $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 2])->assertStatus(409);
        $this->assertSame(0, ClinicalRecordSignature::query()->where('record_id', $recordId)->count());
    }

    public function test_only_a_clinician_with_write_consent_and_a_readable_record_can_sign(): void
    {
        [$recordId] = $this->writeObservation();

        $this->as($this->patientUser)->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertForbidden();
        $this->as($this->rival)->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertNotFound();
        $this->assertSame(0, ClinicalRecordSignature::query()->where('record_id', $recordId)->count());
    }

    public function test_after_a_signed_record_is_amended_a_new_signature_covers_the_new_version(): void
    {
        [$recordId, $entryId] = $this->writeObservation();
        $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 1])->assertCreated();

        // A writer still holding the signed version is refused, then succeeds after reloading.
        $this->postJson("/api/v1/observations/{$entryId}/amendments", ['version' => 1, 'reasonCode' => 'incorrect_entry', 'valueKind' => 'numeric', 'value' => '38.2'])->assertStatus(409);
        $this->postJson("/api/v1/observations/{$entryId}/amendments", ['version' => 2, 'reasonCode' => 'incorrect_entry', 'valueKind' => 'numeric', 'value' => '38.2'])->assertOk();

        $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 2])->assertStatus(409);
        $second = $this->postJson("/api/v1/patient-records/{$recordId}/sign", ['version' => 3])->assertCreated()->json();

        $this->assertSame(3, $second['recordVersion']);
        $this->assertSame(2, ClinicalRecordSignature::query()->where('record_id', $recordId)->count());
        $this->assertSame(2, AuditEvent::query()->where('action', 'clinical.record.sign')->where('target_id', $recordId)->count());
    }
}
