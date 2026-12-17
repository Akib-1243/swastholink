<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTasks\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareTasks\Actions\CreateCareTask;
use App\Modules\CareDelivery\CareTasks\Enums\CareTaskStatus;
use App\Modules\CareDelivery\CareTasks\Queries\CareTaskQuery;
use App\Modules\CareDelivery\CareTasks\Requests\StoreCareTaskRequest;
use App\Modules\CareDelivery\CareTasks\Resources\CareTaskResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareTaskController extends CareRecordController
{
    public function __construct(CareTaskQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareTaskRequest $request, CreateCareTask $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareTaskStatus::Done,
            fn (): array => ['completed_at' => now(), 'completed_by' => $this->user($request)->id]);
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareTaskStatus::Cancelled);
    }

    protected function resource(): string
    {
        return CareTaskResource::class;
    }
}
