<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use App\Modules\HealthcareNetwork\Patients\Services\PatientIdentifierService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * Patient identifier domain (gap G-07 / X-02), against the existing
 * `patient_identifiers` table from the wave 1 migration.
 */
final class PatientIdentifierTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private PatientIdentifierService $identifiers;

    protected function setUp(): void
    {
        parent::setUp();

        if (blank(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }

        $this->createCareScenario();
        $this->identifiers = app(PatientIdentifierService::class);
    }

    public function test_a_national_id_is_stored_encrypted_and_revealed_only_through_the_service(): void
    {
        $identifier = $this->record(PatientIdentifier::TYPE_NATIONAL_ID, '1990 1234 567890');

        $this->assertSame(PatientIdentifier::STATUS_UNVERIFIED, $identifier->status);
        $this->assertSame('19901234567890', $this->identifiers->reveal($identifier));
        $this->assertSame('7890', $identifier->value_last4);
        $this->assertSame(hash('sha256', 'national_id|BD|19901234567890'), $identifier->value_digest);
        $this->assertNotSame('19901234567890', $identifier->value_encrypted);
        $this->assertSame(['value_encrypted', 'value_digest'], $identifier->getHidden());
    }

    public function test_verification_records_how_and_when_and_is_idempotent(): void
    {
        $identifier = $this->record(PatientIdentifier::TYPE_NATIONAL_ID, '1990123456789');

        $verified = $this->identifiers->verify($identifier, $this->patientUser, PatientIdentifier::METHOD_DOCUMENT_SEEN);

        $this->assertSame(PatientIdentifier::STATUS_VERIFIED, $verified->status);
        $this->assertNotNull($verified->verified_at);
        $this->assertSame(PatientIdentifier::METHOD_DOCUMENT_SEEN, $verified->verification_method);
        $this->assertSame(2, $verified->version);

        $again = $this->identifiers->verify($verified, $this->patientUser, PatientIdentifier::METHOD_DGHS);
        $this->assertSame(2, $again->version);
        $this->assertSame(PatientIdentifier::METHOD_DOCUMENT_SEEN, $again->verification_method);
    }

    public function test_recording_the_same_identifier_twice_for_one_patient_is_a_conflict(): void
    {
        $this->record(PatientIdentifier::TYPE_NATIONAL_ID, '1990123456789');

        $this->expectException(ConflictHttpException::class);
        $this->record(PatientIdentifier::TYPE_NATIONAL_ID, '1990123456789');
    }

    public function test_a_replacement_needs_the_live_one_retired_first(): void
    {
        $first = $this->record(PatientIdentifier::TYPE_PASSPORT, 'BX1234567');

        try {
            $this->record(PatientIdentifier::TYPE_PASSPORT, 'BX7654321');
            $this->fail('A second live passport was accepted.');
        } catch (ConflictHttpException) {
            // expected
        }

        $retired = $this->identifiers->retire($first);
        $this->assertSame(PatientIdentifier::STATUS_RETIRED, $retired->status);
        $this->assertNotNull($retired->retired_at);

        $replacement = $this->record(PatientIdentifier::TYPE_PASSPORT, 'BX7654321');
        $this->assertSame(PatientIdentifier::STATUS_UNVERIFIED, $replacement->status);
    }

    public function test_a_national_id_verified_for_one_patient_cannot_be_recorded_for_another(): void
    {
        $first = $this->record(PatientIdentifier::TYPE_NATIONAL_ID, '1990123456789');
        $this->identifiers->verify($first, $this->patientUser, PatientIdentifier::METHOD_DOCUMENT_SEEN);

        $other = Patient::query()->create(['display_name' => 'Second Synthetic Patient', 'status' => 'active']);

        try {
            $this->identifiers->add($other, $this->patientUser, PatientIdentifier::TYPE_NATIONAL_ID, '1990123456789');
            $this->fail('A national id already verified for another patient was accepted.');
        } catch (ConflictHttpException) {
            // expected
        }

        $this->assertSame(0, PatientIdentifier::query()->where('patient_id', $other->id)->count());
    }

    public function test_recorded_values_are_normalised_and_invalid_ones_are_refused(): void
    {
        $this->assertSame('BX1234567', PatientIdentifierService::normalise(PatientIdentifier::TYPE_PASSPORT, ' bx 1234567 '));
        $this->assertSame('19901234567890', PatientIdentifierService::normalise(PatientIdentifier::TYPE_NATIONAL_ID, '1990-1234-567890'));

        $this->expectException(UnprocessableEntityHttpException::class);
        PatientIdentifierService::normalise(PatientIdentifier::TYPE_BIRTH_REGISTRATION, '12345');
    }

    private function record(string $type, string $value): PatientIdentifier
    {
        return $this->identifiers->add(Patient::query()->findOrFail($this->patient), $this->patientUser, $type, $value);
    }
}
