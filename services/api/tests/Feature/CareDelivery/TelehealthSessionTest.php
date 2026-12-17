<?php

declare(strict_types=1);

namespace Tests\Feature\CareDelivery;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\CareDelivery\Telehealth\Models\TelehealthSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class TelehealthSessionTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    public function test_a_verified_clinician_with_consent_creates_and_ends_a_telehealth_session(): void
    {
        $consultation = $this->seedConsultation();

        $created = $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'livekit',
                'startsAt' => '2026-12-20T10:00:00Z',
            ])
            ->assertCreated()
            ->assertJsonPath('consultationId', $consultation->id)
            ->assertJsonPath('providerKey', 'livekit')
            ->assertJsonPath('status', 'scheduled')
            ->assertJsonPath('recordingAllowed', false)
            ->assertJsonPath('version', 1)
            ->assertJsonMissingPath('providerSessionRefEncrypted')
            ->assertJsonMissingPath('provider_session_ref_encrypted');

        $sessionId = (string) $created->json('id');
        $rawRef = TelehealthSession::query()->findOrFail($sessionId)->getRawOriginal('provider_session_ref_encrypted');
        $this->assertIsString($rawRef);
        $this->assertNotSame('', $rawRef);
        $this->assertFalse(str_starts_with($rawRef, 'th_'));

        $this->assertDatabaseHas('audit_events', [
            'action' => 'telehealth.session.create',
            'target_type' => 'telehealth_session',
            'target_id' => $sessionId,
            'workspace_id' => $this->workspace,
        ]);

        $this->as($this->doctor)
            ->postJson("/api/v1/care-delivery/telehealth/{$sessionId}/end", [
                'version' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('status', 'ended')
            ->assertJsonPath('version', 2)
            ->assertJsonPath('endsAt', fn ($value): bool => is_string($value) && $value !== '');

        $this->assertDatabaseHas('audit_events', [
            'action' => 'telehealth.session.end',
            'target_type' => 'telehealth_session',
            'target_id' => $sessionId,
            'workspace_id' => $this->workspace,
        ]);
    }

    public function test_recording_allowed_and_unknown_provider_are_rejected(): void
    {
        $consultation = $this->seedConsultation();

        $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'livekit',
                'recordingAllowed' => true,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('recordingAllowed');

        $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'unknown_provider',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('providerKey');
    }

    public function test_stale_version_and_repeat_end_are_refused(): void
    {
        $consultation = $this->seedConsultation();
        $sessionId = (string) $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'internal',
            ])
            ->assertCreated()
            ->json('id');

        $this->as($this->doctor)
            ->postJson("/api/v1/care-delivery/telehealth/{$sessionId}/end", ['version' => 99])
            ->assertConflict();

        $this->as($this->doctor)
            ->postJson("/api/v1/care-delivery/telehealth/{$sessionId}/end", ['version' => 1])
            ->assertOk();

        $this->as($this->doctor)
            ->postJson("/api/v1/care-delivery/telehealth/{$sessionId}/end", ['version' => 2])
            ->assertConflict();
    }

    public function test_missing_write_consent_is_refused(): void
    {
        $consultation = $this->seedConsultation();

        $this->as($this->patientUser)
            ->postJson("/api/v1/consents/{$this->consent}/revoke")
            ->assertOk();

        $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'internal',
            ])
            ->assertForbidden();
    }

    public function test_outsiders_patients_and_admins_cannot_create_or_end_a_session(): void
    {
        $consultation = $this->seedConsultation();
        $sessionId = (string) $this->as($this->doctor)
            ->postJson('/api/v1/care-delivery/telehealth', [
                'consultationId' => $consultation->id,
                'providerKey' => 'internal',
            ])
            ->assertCreated()
            ->json('id');

        foreach ([$this->rival, $this->patientUser, $this->admin] as $actor) {
            $this->as($actor)
                ->postJson('/api/v1/care-delivery/telehealth', [
                    'consultationId' => $consultation->id,
                    'providerKey' => 'internal',
                ])
                ->assertNotFound();

            $this->as($actor)
                ->postJson("/api/v1/care-delivery/telehealth/{$sessionId}/end", ['version' => 1])
                ->assertNotFound();
        }
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $consultation = $this->seedConsultation();

        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->postJson('/api/v1/care-delivery/telehealth', [
            'consultationId' => $consultation->id,
            'providerKey' => 'internal',
        ])->assertUnauthorized();
    }

    private function seedConsultation(): Consultation
    {
        $encounterId = (string) $this->enter('encounters', ['encounterType' => 'teleconsultation'])
            ->assertCreated()
            ->json('id');

        return Consultation::query()->create([
            'encounter_id' => $encounterId,
            'modality' => 'video',
            'status' => 'in_progress',
        ]);
    }
}
