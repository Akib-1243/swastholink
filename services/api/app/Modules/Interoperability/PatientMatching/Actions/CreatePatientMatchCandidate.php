<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Actions;

use App\Modules\Interoperability\PatientMatching\Models\PatientMatchReview;
use Illuminate\Support\Facades\DB;

/**
 * Records a possible match for a person to review. Only patients the system's
 * workspace already has records for may be named, so a candidate never reveals
 * a patient the workspace could not see. Nothing is merged here.
 * Call inside a transaction.
 */
final class CreatePatientMatchCandidate
{
    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input): PatientMatchReview
    {
        $system = DB::table('external_systems')->where('id', $input['externalSystemId'])->first(['workspace_id', 'status']);
        abort_unless($system !== null && $system->status === 'active', 409, 'This system is not active.');
        foreach (array_filter([$input['candidatePatientId'], $input['firstPatientId'] ?? null]) as $patientId) {
            abort_unless(DB::table('patient_records')->where('patient_id', $patientId)->where('workspace_id', $system->workspace_id)->exists(),
                422, 'Only patients this workspace has records for may be matched.');
        }
        $open = PatientMatchReview::query()->where('external_system_id', $input['externalSystemId'])
            ->where('candidate_patient_id', $input['candidatePatientId'])->where('status', 'open')->get()
            ->first(fn (PatientMatchReview $review): bool => $review->external_key_encrypted === $input['externalKey']);
        abort_if($open !== null, 409, 'This match is already waiting for review.');

        return PatientMatchReview::query()->create([
            'external_system_id' => $input['externalSystemId'],
            'external_key_encrypted' => $input['externalKey'],
            'first_patient_id' => $input['firstPatientId'] ?? null,
            'candidate_patient_id' => $input['candidatePatientId'],
            'match_reasons' => array_values($input['matchReasons']),
            'status' => 'open',
        ])->refresh();
    }
}
