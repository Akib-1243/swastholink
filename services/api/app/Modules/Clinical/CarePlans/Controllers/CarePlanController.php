<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Controllers;

use App\Modules\Clinical\CarePlans\Actions\ChangeCarePlanStatus;
use App\Modules\Clinical\CarePlans\Enums\CarePlanStatus;
use App\Modules\Clinical\CarePlans\Models\CarePlan;
use App\Modules\Clinical\CarePlans\Requests\ChangeCarePlanStatusRequest;
use App\Modules\Clinical\CarePlans\Requests\StoreCarePlanRequest;
use App\Modules\Clinical\CarePlans\Resources\CarePlanResource;
use App\Modules\Clinical\PatientRecords\Controllers\ClinicalEntryController;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Http\JsonResponse;

final class CarePlanController extends ClinicalEntryController
{
    public function store(StoreCarePlanRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    public function amend(StoreCarePlanRequest $request, string $id): JsonResponse
    {
        return $this->correct($request, $id);
    }

    public function activate(ChangeCarePlanStatusRequest $request, string $id, ChangeCarePlanStatus $action): JsonResponse
    {
        $plan = $this->find($request, $id);
        $action->handle($request, $plan, CarePlanStatus::Active);
        $this->audit->record($request, 'clinical.care_plan.activate', 'clinical_record', $plan->record_id, workspaceId: $plan->record?->workspace_id);

        return $this->respond($request, $plan);
    }

    public function hold(ChangeCarePlanStatusRequest $request, string $id, ChangeCarePlanStatus $action): JsonResponse
    {
        $plan = $this->find($request, $id);
        $action->handle($request, $plan, CarePlanStatus::OnHold);
        $this->audit->record($request, 'clinical.care_plan.hold', 'clinical_record', $plan->record_id, workspaceId: $plan->record?->workspace_id);

        return $this->respond($request, $plan);
    }

    public function complete(ChangeCarePlanStatusRequest $request, string $id, ChangeCarePlanStatus $action): JsonResponse
    {
        $plan = $this->find($request, $id);
        $action->handle($request, $plan, CarePlanStatus::Completed);
        $this->audit->record($request, 'clinical.care_plan.complete', 'clinical_record', $plan->record_id, workspaceId: $plan->record?->workspace_id);

        return $this->respond($request, $plan);
    }

    public function cancel(ChangeCarePlanStatusRequest $request, string $id, ChangeCarePlanStatus $action): JsonResponse
    {
        $plan = $this->find($request, $id);
        $action->handle($request, $plan, CarePlanStatus::Cancelled);
        $this->audit->record($request, 'clinical.care_plan.cancel', 'clinical_record', $plan->record_id, workspaceId: $plan->record?->workspace_id);

        return $this->respond($request, $plan);
    }

    protected function entry(): ClinicalEntry
    {
        return new CarePlan;
    }

    protected function resource(): string
    {
        return CarePlanResource::class;
    }
}
