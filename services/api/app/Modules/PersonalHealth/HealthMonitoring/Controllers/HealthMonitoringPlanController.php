<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\PersonalHealth\HealthMonitoring\Actions\CreateHealthMonitoringPlan;
use App\Modules\PersonalHealth\HealthMonitoring\Actions\RecordHealthMeasurement;
use App\Modules\PersonalHealth\HealthMonitoring\Enums\MonitoringPlanStatus;
use App\Modules\PersonalHealth\HealthMonitoring\Models\HealthMonitoringPlan;
use App\Modules\PersonalHealth\HealthMonitoring\Policies\HealthMonitoringPlanPolicy;
use App\Modules\PersonalHealth\HealthMonitoring\Queries\HealthMonitoringPlanQuery;
use App\Modules\PersonalHealth\HealthMonitoring\Requests\StoreHealthMeasurementRequest;
use App\Modules\PersonalHealth\HealthMonitoring\Requests\StoreHealthMonitoringPlanRequest;
use App\Modules\PersonalHealth\HealthMonitoring\Resources\HealthMeasurementResource;
use App\Modules\PersonalHealth\HealthMonitoring\Resources\HealthMonitoringPlanResource;
use App\Modules\PersonalHealth\HealthMonitoring\Services\ActiveMonitoringPlan;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthMonitoringPlanController extends CareRecordController
{
    public function __construct(HealthMonitoringPlanQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private HealthMonitoringPlanPolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    /** With the newest readings. */
    public function show(Request $request, string $id): JsonResponse
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->find($request, $id);
        $plan->load(['measurements' => fn ($q) => $q->with('patient')->orderByDesc('measured_at')->orderBy('id')->limit(30)]);
        $this->logRead($request, $plan);

        return $this->respond($request, $plan);
    }

    public function store(StoreHealthMonitoringPlanRequest $request, CreateHealthMonitoringPlan $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function pause(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), MonitoringPlanStatus::Paused);
    }

    public function resume(ChangeCareStatusRequest $request, string $id, ActiveMonitoringPlan $active): JsonResponse
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->find($request, $id);

        return $this->move($request, $plan, MonitoringPlanStatus::Active, function () use ($plan, $active): array {
            $active->ensureNone($plan->patient_id, $plan->workspace_id, $plan->metric_code);

            return [];
        });
    }

    public function end(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->find($request, $id);

        return $this->move($request, $plan, MonitoringPlanStatus::Ended, function () use ($plan): array {
            $last = max(now('Asia/Dhaka')->toDateString(), $plan->starts_on->toDateString());

            return ['ends_on' => $plan->ends_on === null ? $last : min($last, $plan->ends_on->toDateString())];
        });
    }

    /** Nobody is alerted, whatever the value is. */
    public function measure(StoreHealthMeasurementRequest $request, string $id, RecordHealthMeasurement $record): JsonResponse
    {
        /** @var HealthMonitoringPlan $plan */
        $plan = $this->find($request, $id);
        abort_unless($this->policy->measure($this->user($request), $plan), 403);
        $measurement = $record->handle($request, $plan, $this->user($request));
        $this->logWrite($request, $plan);

        return response()->json((new HealthMeasurementResource($measurement))->resolve($request), 201);
    }

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        abort_unless($this->policy->write($user, $record->patientId(), $record->workspaceId()), 403, 'The patient has not agreed that this workspace adds observations.');
    }

    protected function resource(): string
    {
        return HealthMonitoringPlanResource::class;
    }
}
