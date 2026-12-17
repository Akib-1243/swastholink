<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\PersonalHealth\PreventiveHealth\Actions\CreatePreventiveHealthPlan;
use App\Modules\PersonalHealth\PreventiveHealth\Enums\PreventivePlanStatus;
use App\Modules\PersonalHealth\PreventiveHealth\Models\PreventiveHealthPlan;
use App\Modules\PersonalHealth\PreventiveHealth\Policies\PreventiveHealthPlanPolicy;
use App\Modules\PersonalHealth\PreventiveHealth\Queries\PreventiveHealthPlanQuery;
use App\Modules\PersonalHealth\PreventiveHealth\Requests\CompletePreventiveHealthPlanRequest;
use App\Modules\PersonalHealth\PreventiveHealth\Requests\StorePreventiveHealthPlanRequest;
use App\Modules\PersonalHealth\PreventiveHealth\Resources\PreventiveHealthPlanResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class PreventiveHealthPlanController extends CareRecordController
{
    public function __construct(PreventiveHealthPlanQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private PreventiveHealthPlanPolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StorePreventiveHealthPlanRequest $request, CreatePreventiveHealthPlan $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function complete(CompletePreventiveHealthPlanRequest $request, string $id, CareReferences $references): JsonResponse
    {
        /** @var PreventiveHealthPlan $plan */
        $plan = $this->find($request, $id);

        return $this->move($request, $plan, PreventivePlanStatus::Completed, function () use ($request, $plan, $references): array {
            $recordId = $request->validated('recordId');
            if ($recordId !== null) {
                $references->record($this->user($request), $recordId, $plan->patient_id, $plan->workspace_id);
            }

            return ['completed_record_id' => $recordId];
        });
    }

    public function decline(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), PreventivePlanStatus::Declined);
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), PreventivePlanStatus::Cancelled);
    }

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        $allowed = $next === PreventivePlanStatus::Declined
            ? $this->policy->decline($user, $record->patientId(), $record->workspaceId())
            : $this->policy->write($user, $record->patientId(), $record->workspaceId());
        abort_unless($allowed, 403, 'The patient has not agreed that you manage their care for this workspace.');
    }

    protected function resource(): string
    {
        return PreventiveHealthPlanResource::class;
    }
}
