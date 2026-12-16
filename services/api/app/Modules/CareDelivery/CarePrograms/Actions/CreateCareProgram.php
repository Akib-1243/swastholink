<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Actions;

use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use App\Modules\CareDelivery\CarePrograms\Policies\CareProgramPolicy;
use App\Modules\CareDelivery\CarePrograms\Requests\StoreCareProgramRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;

/** Call inside a transaction. */
final class CreateCareProgram
{
    public function __construct(private CareProgramPolicy $policy) {}

    public function handle(StoreCareProgramRequest $request, User $user): CareProgram
    {
        $workspaceId = $request->string('workspaceId')->toString();
        abort_unless($this->policy->manage($user, $workspaceId), 403, 'Only a manager of the workspace can add a program.');
        Workspace::query()->whereKey($workspaceId)->lockForUpdate()->sole();
        abort_if(CareProgram::query()->where('workspace_id', $workspaceId)->where('name', $request->validated('name'))->exists(), 409, 'The workspace already has a program with this name.');

        return CareProgram::query()->create([
            'workspace_id' => $workspaceId,
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'condition_code' => $request->validated('conditionCode'),
        ]);
    }
}
