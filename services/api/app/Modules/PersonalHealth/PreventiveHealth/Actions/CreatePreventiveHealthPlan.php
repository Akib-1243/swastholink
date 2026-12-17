<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Actions;

use App\Modules\PersonalHealth\PreventiveHealth\Models\PreventiveHealthPlan;
use App\Modules\PersonalHealth\PreventiveHealth\Policies\PreventiveHealthPlanPolicy;
use App\Modules\PersonalHealth\PreventiveHealth\Requests\StorePreventiveHealthPlanRequest;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class CreatePreventiveHealthPlan
{
    public function __construct(private PreventiveHealthPlanPolicy $policy) {}

    public function handle(StorePreventiveHealthPlanRequest $request, User $user): PreventiveHealthPlan
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        abort_unless($this->policy->write($user, $patientId, $workspaceId), 403, 'The patient has not agreed that you manage their care for this workspace.');

        return PreventiveHealthPlan::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'intervention_code' => $request->validated('interventionCode'),
            'title' => $request->validated('title'),
            'due_on' => $request->validated('dueOn'),
        ]);
    }
}
