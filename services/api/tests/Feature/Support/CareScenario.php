<?php

declare(strict_types=1);

namespace Tests\Feature\Support;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\RoleSeeder;
use Illuminate\Testing\TestResponse;

/** A patient, an approved clinic with one verified doctor, and a verified doctor who works elsewhere. */
trait CareScenario
{
    use PlatformScenario;

    private User $patientUser;

    private User $doctor;

    private User $rival;

    private string $patient;

    private string $doctorId;

    private string $rivalId;

    private string $rivalWorkspace;

    private function createCareScenario(): void
    {
        $this->seed(RoleSeeder::class);
        $this->createScenario();
        $this->patientUser = $this->outsider;
        $this->doctor = $this->member;
        $this->rival = User::factory()->create(['name' => 'Rita Rival']);
        $this->patient = $this->as($this->patientUser)->postJson('/api/v1/patients',
            ['displayName' => 'Pat Patient', 'birthDate' => '1990-05-01', 'administrativeGender' => 'female'])->assertCreated()->json('id');
        foreach ([$this->doctor, $this->rival] as $index => $user) {
            $this->as($user)->postJson('/api/v1/onboarding/professional', ['publicName' => "Dr. {$user->name}", 'professionCode' => 'physician',
                'credential' => ['issuer' => 'BMDC', 'credentialType' => 'medical_license', 'identifier' => "SYNTH-{$index}"]])->assertCreated();
        }
        $this->as($this->admin);
        foreach (VerificationRequest::query()->pluck('id') as $id) {
            $this->postJson("/api/v1/verification-requests/{$id}/approve", ['reasonCode' => 'verified_synthetic'])->assertOk();
        }
        $this->doctorId = (string) $this->doctor->professional()->sole()->getKey();
        $this->rivalId = (string) $this->rival->professional()->sole()->getKey();
        $this->rivalWorkspace = (string) $this->rival->ownedWorkspaces()->sole()->getKey();
    }

    /** The patient and the clinic are connected. */
    private function connect(): string
    {
        $id = $this->as($this->patientUser)->postJson('/api/v1/patient-connections', ['patientId' => $this->patient, 'workspaceId' => $this->workspace])->assertCreated()->json('id');
        $this->as($this->doctor)->postJson("/api/v1/patient-connections/{$id}/accept")->assertOk();

        return $id;
    }

    /**
     * The patient gives the clinic consent.
     *
     * @param  list<array<string, string>>  $scopes
     * @param  array<string, mixed>  $changes
     */
    private function grant(array $scopes, array $changes = []): TestResponse
    {
        return $this->as($this->patientUser)->postJson('/api/v1/consents', array_filter([...$this->consentBody($scopes), 'confirmed' => true, ...$changes], fn (mixed $value): bool => $value !== ''));
    }

    /**
     * @param  list<array<string, string>>  $scopes
     * @return array<string, mixed>
     */
    private function consentBody(array $scopes): array
    {
        return ['patientId' => $this->patient, 'recipientWorkspaceId' => $this->workspace, 'purpose' => 'treatment',
            'validUntil' => now()->addDays(30)->toIso8601ZuluString(), 'scopes' => $scopes];
    }

    /** The clinic's doctor writes one record. */
    private function writeRecord(string $kind = 'observation', string $eventAt = '2026-01-02T09:00:00Z'): TestResponse
    {
        return $this->as($this->doctor)->postJson('/api/v1/patient-records',
            ['patientId' => $this->patient, 'workspaceId' => $this->workspace, 'recordKind' => $kind, 'eventAt' => $eventAt]);
    }
}
