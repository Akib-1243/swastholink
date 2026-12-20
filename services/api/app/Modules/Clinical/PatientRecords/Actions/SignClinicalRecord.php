<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Actions;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Events\ClinicalRecordSigned;
use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordSignature;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\PatientRecords\Services\ClinicalRecordIntegrityService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

/**
 * A clinician signs the current version of a clinical record.
 *
 * Conservative rule (stated default): any clinician with write consent for the
 * record may sign it; an empty record or one entered in error cannot be signed;
 * the caller must hold the current version. Signing keeps the signer, the time
 * and a SHA-256 of the signed record, and moves the record to its next version
 * so anyone still holding the signed version is told to reload. Later changes
 * still go through an amendment, which keeps what was signed before.
 *
 * Call inside a transaction.
 */
final class SignClinicalRecord
{
    public function __construct(
        private ConsentEvaluationService $consents,
        private ClinicalRecordIntegrityService $integrity,
    ) {}

    public function handle(User $signer, PatientRecord $record, int $expectedVersion): ClinicalRecordSignature
    {
        abort_unless($this->consents->mayWrite($signer, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id),
            403, 'The patient has not allowed this.');

        // Locked before reading, so the signature covers exactly the version read.
        $record = PatientRecord::query()->whereKey($record->id)->lockForUpdate()->sole();

        // The same request again: the signature of that version is the answer.
        $existing = ClinicalRecordSignature::query()
            ->where('record_id', $record->id)
            ->where('record_version', $expectedVersion)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'A record entered in error cannot be signed.');
        abort_unless($record->has_content, 409, 'Only a record with content can be signed.');
        abort_unless($record->version === $expectedVersion, 409, 'This record was changed by someone else. Reload it and try again.');

        $signature = ClinicalRecordSignature::query()->create([
            'record_id' => $record->id,
            'signed_by' => $signer->id,
            'record_version' => $record->version,
            'content_hash' => $this->integrity->hash($record),
            'signed_at' => now(),
        ]);

        // The version moves on, so a writer still holding the signed version is told to reload.
        $record->forceFill(['version' => $record->version + 1])->save();

        ClinicalRecordSigned::dispatch($signature);

        return $signature;
    }
}
