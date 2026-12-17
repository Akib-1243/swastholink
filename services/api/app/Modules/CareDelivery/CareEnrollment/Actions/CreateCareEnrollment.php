<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Actions;

use App\Modules\CareDelivery\CareEnrollment\Enums\CareEnrollmentStatus;
use App\Modules\CareDelivery\CareEnrollment\Models\CareEnrollment;
use App\Modules\CareDelivery\CareEnrollment\Requests\StoreCareEnrollmentRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CarePrograms\Enums\CareProgramStatus;
use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use App\Modules\CareDelivery\CarePrograms\Queries\CareProgramQuery;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreateCareEnrollment
{
    public function __construct(private CareProgramQuery $programs, private CareAccess $access) {}

    public function handle(StoreCareEnrollmentRequest $request, User $user): CareEnrollment
    {
        $program = $this->programs->visibleTo($user)->findOrFail($request->validated('programId'));
        $patientId = $request->string('patientId')->toString();
        $this->access->authorizeWrite($user, $patientId, $program->workspace_id);
        CareProgram::query()->whereKey($program->id)->lockForUpdate()->sole();
        $program->refresh();
        abort_unless($program->status === CareProgramStatus::Active, 409, 'This program is not active.');
        abort_if(CareEnrollment::query()->where('program_id', $program->id)->where('patient_id', $patientId)
            ->where('status', CareEnrollmentStatus::Active)->exists(), 409, 'The patient is already enrolled in this program.');

        return CareEnrollment::query()->create(['program_id' => $program->id, 'patient_id' => $patientId, 'enrolled_at' => now()]);
    }
}
