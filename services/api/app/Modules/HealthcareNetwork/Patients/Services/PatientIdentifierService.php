<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Patients\Models\PatientIdentifier;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Recording, verifying and retiring patient identifiers.
 *
 * Ownership is HealthcareNetwork/Patients (tracker 1.1). Routes and the
 * registry change are a separate, approved step; this service holds the rules
 * so that the controller and any FHIR import share one implementation.
 */
final class PatientIdentifierService
{
    public function add(
        Patient $patient,
        User $actor,
        string $type,
        string $value,
        string $issuingCountry = 'BD',
    ): PatientIdentifier {
        $normalised = self::normalise($type, $value);
        $country = strtoupper(trim($issuingCountry));

        if (preg_match('/^[A-Z]{2}$/', $country) !== 1) {
            throw new UnprocessableEntityHttpException('The issuing country must be a two-letter code.');
        }

        $digest = self::digest($type, $country, $normalised);

        return DB::transaction(function () use ($patient, $actor, $type, $country, $normalised, $digest): PatientIdentifier {
            $this->assertCanRecord($patient->id, $type, $country, $digest);

            return PatientIdentifier::query()->create([
                'patient_id' => $patient->id,
                'identifier_type' => $type,
                'issuing_country' => $country,
                'value_encrypted' => Crypt::encryptString($normalised),
                'value_digest' => $digest,
                'value_last4' => substr($normalised, -4),
                'status' => PatientIdentifier::STATUS_UNVERIFIED,
                'recorded_by' => $actor->id,
                'version' => 1,
            ]);
        });
    }

    /** The full normalised value, for the owner and an authorised verifier only. */
    public function reveal(PatientIdentifier $identifier): string
    {
        return Crypt::decryptString($identifier->value_encrypted);
    }

    public function verify(PatientIdentifier $identifier, User $verifier, string $method): PatientIdentifier
    {
        if (! in_array($method, PatientIdentifier::METHODS, true)) {
            throw new UnprocessableEntityHttpException('Unknown verification method.');
        }

        if ($identifier->status === PatientIdentifier::STATUS_RETIRED) {
            throw new ConflictHttpException('A retired identifier cannot be verified.');
        }

        if ($identifier->status === PatientIdentifier::STATUS_VERIFIED) {
            return $identifier;
        }

        $takenElsewhere = PatientIdentifier::query()
            ->where('identifier_type', $identifier->identifier_type)
            ->where('issuing_country', $identifier->issuing_country)
            ->where('value_digest', $identifier->value_digest)
            ->where('status', PatientIdentifier::STATUS_VERIFIED)
            ->whereKeyNot($identifier->id)
            ->exists();

        if ($takenElsewhere) {
            throw new ConflictHttpException('This identifier is already verified for another patient.');
        }

        $identifier->forceFill([
            'status' => PatientIdentifier::STATUS_VERIFIED,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'verification_method' => $method,
            'version' => $identifier->version + 1,
        ])->save();

        return $identifier->refresh();
    }

    public function retire(PatientIdentifier $identifier): PatientIdentifier
    {
        if ($identifier->status === PatientIdentifier::STATUS_RETIRED) {
            return $identifier;
        }

        $identifier->forceFill([
            'status' => PatientIdentifier::STATUS_RETIRED,
            'retired_at' => now(),
            'version' => $identifier->version + 1,
        ])->save();

        return $identifier->refresh();
    }

    /** Digits only for national and birth-registration numbers; upper-case, punctuation-free for the rest. */
    public static function normalise(string $type, string $value): string
    {
        $trimmed = trim($value);

        $normalised = match ($type) {
            PatientIdentifier::TYPE_NATIONAL_ID, PatientIdentifier::TYPE_BIRTH_REGISTRATION => preg_replace('/\D+/', '', $trimmed) ?? '',
            PatientIdentifier::TYPE_PASSPORT => strtoupper(preg_replace('/\s+/', '', $trimmed) ?? ''),
            PatientIdentifier::TYPE_UHID => strtoupper(preg_replace('/\s+/', '', $trimmed) ?? ''),
            default => throw new UnprocessableEntityHttpException('Unknown identifier type.'),
        };

        $valid = match ($type) {
            PatientIdentifier::TYPE_NATIONAL_ID => preg_match('/^[0-9]{10,17}$/', $normalised) === 1,
            PatientIdentifier::TYPE_BIRTH_REGISTRATION => preg_match('/^[0-9]{17}$/', $normalised) === 1,
            PatientIdentifier::TYPE_PASSPORT => preg_match('/^[A-Z0-9]{6,12}$/', $normalised) === 1,
            PatientIdentifier::TYPE_UHID => preg_match('/^[A-Z0-9][A-Z0-9-]{2,31}$/', $normalised) === 1,
        };

        if (! $valid) {
            throw new UnprocessableEntityHttpException('The identifier value is not valid for its type.');
        }

        return $normalised;
    }

    public static function digest(string $type, string $country, string $normalised): string
    {
        return hash('sha256', $type.'|'.$country.'|'.$normalised);
    }

    private function assertCanRecord(string $patientId, string $type, string $country, string $digest): void
    {
        $live = PatientIdentifier::query()
            ->where('patient_id', $patientId)
            ->where('identifier_type', $type)
            ->where('issuing_country', $country)
            ->where('status', '!=', PatientIdentifier::STATUS_RETIRED)
            ->first();

        if ($live !== null && $live->value_digest === $digest) {
            throw new ConflictHttpException('This identifier is already recorded for the patient.');
        }

        if ($live !== null) {
            throw new ConflictHttpException('Another identifier of this type is on file; retire it before adding a replacement.');
        }

        $verifiedElsewhere = PatientIdentifier::query()
            ->where('identifier_type', $type)
            ->where('issuing_country', $country)
            ->where('value_digest', $digest)
            ->where('status', PatientIdentifier::STATUS_VERIFIED)
            ->where('patient_id', '!=', $patientId)
            ->exists();

        if ($verifiedElsewhere) {
            throw new ConflictHttpException('This identifier is already verified for another patient.');
        }
    }
}
