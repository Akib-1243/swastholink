<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEscalations\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEscalations\Actions\CreateCareEscalation;
use App\Modules\CareDelivery\CareEscalations\Enums\CareEscalationStatus;
use App\Modules\CareDelivery\CareEscalations\Queries\CareEscalationQuery;
use App\Modules\CareDelivery\CareEscalations\Requests\StoreCareEscalationRequest;
use App\Modules\CareDelivery\CareEscalations\Resources\CareEscalationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareEscalationController extends CareRecordController
{
    public function __construct(CareEscalationQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareEscalationRequest $request, CreateCareEscalation $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function acknowledge(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEscalationStatus::Acknowledged, fn (): array => ['acknowledged_at' => now()]);
    }

    public function resolve(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEscalationStatus::Resolved, fn (): array => ['resolved_at' => now()]);
    }

    protected function resource(): string
    {
        return CareEscalationResource::class;
    }
}
