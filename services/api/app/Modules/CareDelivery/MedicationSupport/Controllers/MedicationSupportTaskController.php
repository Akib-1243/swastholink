<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\MedicationSupport\Actions\CreateMedicationSupportTask;
use App\Modules\CareDelivery\MedicationSupport\Enums\MedicationSupportStatus;
use App\Modules\CareDelivery\MedicationSupport\Models\MedicationSupportTask;
use App\Modules\CareDelivery\MedicationSupport\Queries\MedicationSupportTaskQuery;
use App\Modules\CareDelivery\MedicationSupport\Requests\StoreMedicationSupportTaskRequest;
use App\Modules\CareDelivery\MedicationSupport\Resources\MedicationSupportTaskResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class MedicationSupportTaskController extends CareRecordController
{
    public function __construct(MedicationSupportTaskQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreMedicationSupportTaskRequest $request, CreateMedicationSupportTask $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** The patient took the dose. */
    public function take(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), MedicationSupportStatus::Taken,
            fn (): array => ['confirmed_at' => now(), 'confirmed_by' => $this->user($request)->id]);
    }

    public function miss(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var MedicationSupportTask $task */
        $task = $this->find($request, $id);

        return $this->move($request, $task, MedicationSupportStatus::Missed, function () use ($task): array {
            abort_if($task->due_at->isFuture(), 409, 'The time of this dose has not come yet. Skip it instead.');

            return [];
        });
    }

    /** Left out on purpose. */
    public function skip(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), MedicationSupportStatus::Skipped);
    }

    protected function resource(): string
    {
        return MedicationSupportTaskResource::class;
    }
}
