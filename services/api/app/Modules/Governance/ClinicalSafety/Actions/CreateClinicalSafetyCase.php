<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Actions;

use App\Modules\Governance\ClinicalSafety\Models\ClinicalSafetyCase;
use App\Modules\Governance\ClinicalSafety\Policies\ClinicalSafetyCasePolicy;
use App\Modules\Governance\ClinicalSafety\Requests\StoreClinicalSafetyCaseRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Validation\ValidationException;

final class CreateClinicalSafetyCase
{
    public function __construct(private ClinicalSafetyCasePolicy $policy, private ConsentEvaluationService $consents) {}

    public function handle(StoreClinicalSafetyCaseRequest $request, User $user): ClinicalSafetyCase
    {
        $workspaceId = $request->string('workspaceId')->toString();
        abort_unless($this->policy->write($user, $workspaceId), 403);
        $recordId = $request->validated('recordId');
        if ($recordId !== null && $this->consents->readable($user, $workspaceId)->whereKey($recordId)->doesntExist()) {
            throw ValidationException::withMessages(['recordId' => ['This record was not found in the workspace.']]);
        }

        return ClinicalSafetyCase::query()->create([
            'workspace_id' => $workspaceId,
            'record_id' => $recordId,
            'title' => $request->validated('title'),
            'hazard' => $request->validated('hazard'),
            'mitigation' => $request->validated('mitigation'),
            'written_by' => $user->id,
        ]);
    }
}
