<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\HomeCare\Actions\CreateHomeCarePlan;
use App\Modules\CareDelivery\HomeCare\Enums\HomeCarePlanStatus;
use App\Modules\CareDelivery\HomeCare\Queries\HomeCarePlanQuery;
use App\Modules\CareDelivery\HomeCare\Requests\StoreHomeCarePlanRequest;
use App\Modules\CareDelivery\HomeCare\Resources\HomeCarePlanResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class HomeCarePlanController extends CareRecordController
{
    public function __construct(HomeCarePlanQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreHomeCarePlanRequest $request, CreateHomeCarePlan $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function activate(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), HomeCarePlanStatus::Active);
    }

    public function end(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), HomeCarePlanStatus::Ended);
    }

    protected function resource(): string
    {
        return HomeCarePlanResource::class;
    }
}
