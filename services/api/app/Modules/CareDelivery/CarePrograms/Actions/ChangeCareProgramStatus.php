<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Actions;

use App\Modules\CareDelivery\CareEnrollment\Enums\CareEnrollmentStatus;
use App\Modules\CareDelivery\CareEnrollment\Models\CareEnrollment;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CarePrograms\Enums\CareProgramStatus;
use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use App\Modules\CareDelivery\CarePrograms\Policies\CareProgramPolicy;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class ChangeCareProgramStatus
{
    public function __construct(private CareProgramPolicy $policy) {}

    public function handle(ChangeCareStatusRequest $request, User $user, CareProgram $program, CareProgramStatus $next): void
    {
        abort_unless($this->policy->manage($user, $program->workspace_id), 403, 'Only a manager of the workspace can change a program.');
        CareProgram::query()->whereKey($program->id)->lockForUpdate()->sole();
        $program->refresh();
        abort_unless($program->status->canBecome($next), 409, "This cannot be done while the status is {$program->status->value}.");
        abort_if($next === CareProgramStatus::Closed
            && CareEnrollment::query()->where('program_id', $program->id)->where('status', CareEnrollmentStatus::Active)->exists(), 409, 'Patients are still enrolled in this program.');

        $program->changeAtVersion($request->integer('version'), ['status' => $next]);
    }
}
