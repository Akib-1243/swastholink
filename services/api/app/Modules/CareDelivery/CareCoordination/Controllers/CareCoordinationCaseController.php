<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareCoordination\Controllers;

use App\Modules\CareDelivery\CareCoordination\Actions\CreateCareCoordinationCase;
use App\Modules\CareDelivery\CareCoordination\Enums\CareCoordinationCaseStatus;
use App\Modules\CareDelivery\CareCoordination\Queries\CareCoordinationCaseQuery;
use App\Modules\CareDelivery\CareCoordination\Requests\StoreCareCoordinationCaseRequest;
use App\Modules\CareDelivery\CareCoordination\Resources\CareCoordinationCaseResource;
use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareCoordinationCaseController extends CareRecordController
{
    public function __construct(CareCoordinationCaseQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareCoordinationCaseRequest $request, CreateCareCoordinationCase $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function close(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareCoordinationCaseStatus::Closed, fn (): array => ['closed_at' => now()]);
    }

    protected function resource(): string
    {
        return CareCoordinationCaseResource::class;
    }
}
