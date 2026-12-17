<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticWorkController;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\Laboratory\Actions\CreateLaboratoryWorkItem;
use App\Modules\Diagnostics\Laboratory\Enums\LaboratoryWorkStatus;
use App\Modules\Diagnostics\Laboratory\Models\LaboratoryWorkItem;
use App\Modules\Diagnostics\Laboratory\Queries\LaboratoryWorkItemQuery;
use App\Modules\Diagnostics\Laboratory\Requests\StoreLaboratoryWorkItemRequest;
use App\Modules\Diagnostics\Laboratory\Resources\LaboratoryWorkItemResource;
use App\Modules\Diagnostics\SpecimenManagement\Enums\SpecimenStatus;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LaboratoryWorkItemController extends DiagnosticWorkController
{
    public function __construct(LaboratoryWorkItemQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, DiagnosticOrderAccess $orders)
    {
        parent::__construct($records, $access, $change, $audit, $orders);
    }

    public function store(StoreLaboratoryWorkItemRequest $request, CreateLaboratoryWorkItem $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function start(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $work = $this->work($request, $id);

        return $this->advance($request, $work, LaboratoryWorkStatus::Running, function () use ($work): array {
            $sample = $this->lockSample($work);
            abort_if($sample !== null && $sample->status !== SpecimenStatus::Received, 409, 'The sample is not in the laboratory.');

            return ['started_at' => now()];
        });
    }

    public function submitReview(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $work = $this->work($request, $id);

        return $this->advance($request, $work, LaboratoryWorkStatus::AwaitingReview, function () use ($work): array {
            $this->refuseRejectedSample($work);

            return [];
        });
    }

    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $work = $this->work($request, $id);

        return $this->advance($request, $work, LaboratoryWorkStatus::Done, function () use ($work): array {
            $this->refuseRejectedSample($work);

            return ['finished_at' => now()];
        });
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->work($request, $id), LaboratoryWorkStatus::Cancelled);
    }

    protected function resource(): string
    {
        return LaboratoryWorkItemResource::class;
    }

    private function work(Request $request, string $id): LaboratoryWorkItem
    {
        /** @var LaboratoryWorkItem */
        return $this->find($request, $id);
    }

    private function lockSample(LaboratoryWorkItem $work): ?Specimen
    {
        return $work->specimen_id === null ? null : Specimen::query()->whereKey($work->specimen_id)->lockForUpdate()->sole();
    }

    /** A sample can be rejected while the test runs. Its values must not be used. */
    private function refuseRejectedSample(LaboratoryWorkItem $work): void
    {
        abort_if($this->lockSample($work)?->rejected_reason_code !== null, 409, 'The sample was rejected. Cancel this and start again with a new sample.');
    }
}
