<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;
use App\Modules\CareDelivery\CareVisits\Requests\CompleteCareVisitRequest;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;

/** Checks the medical record of the visit, and gives the end time. Runs while the visit is locked. */
final class FinishCareVisit
{
    public function __construct(private CareReferences $references) {}

    /**
     * @return array<string, mixed>
     */
    public function changes(CompleteCareVisitRequest $request, User $user, CareVisit $visit): array
    {
        $encounterId = $request->validated('encounterId');
        if ($encounterId !== null) {
            $encounter = $this->references->encounter($user, $encounterId, $visit->patientId(), $visit->workspaceId());
            PatientRecord::query()->whereKey($encounter->record_id)->lockForUpdate()->sole();
            abort_if(CareVisit::query()->where('encounter_id', $encounterId)->exists(), 409, 'This visit record belongs to another visit.');
        }

        return ['finished_at' => now(), 'encounter_id' => $encounterId];
    }
}
