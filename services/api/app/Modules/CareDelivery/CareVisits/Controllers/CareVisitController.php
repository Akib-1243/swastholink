<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareVisits\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareVisits\Actions\CreateCareVisit;
use App\Modules\CareDelivery\CareVisits\Actions\FinishCareVisit;
use App\Modules\CareDelivery\CareVisits\Enums\CareVisitStatus;
use App\Modules\CareDelivery\CareVisits\Models\CareVisit;
use App\Modules\CareDelivery\CareVisits\Queries\CareVisitQuery;
use App\Modules\CareDelivery\CareVisits\Requests\CompleteCareVisitRequest;
use App\Modules\CareDelivery\CareVisits\Requests\StoreCareVisitRequest;
use App\Modules\CareDelivery\CareVisits\Resources\CareVisitResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareVisitController extends CareRecordController
{
    public function __construct(CareVisitQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareVisitRequest $request, CreateCareVisit $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** The professional has arrived. */
    public function start(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareVisitStatus::InProgress, fn (): array => ['arrived_at' => now()]);
    }

    public function complete(CompleteCareVisitRequest $request, string $id, FinishCareVisit $finish): JsonResponse
    {
        /** @var CareVisit $visit */
        $visit = $this->find($request, $id);

        return $this->move($request, $visit, CareVisitStatus::Completed, fn (): array => $finish->changes($request, $this->user($request), $visit));
    }

    /** It did not take place, for example because nobody was at home. */
    public function miss(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var CareVisit $visit */
        $visit = $this->find($request, $id);

        return $this->move($request, $visit, CareVisitStatus::Missed, function () use ($visit): array {
            abort_if($visit->scheduled_at->isFuture(), 409, 'The time of this visit has not come yet. Cancel it instead.');

            return [];
        });
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareVisitStatus::Cancelled);
    }

    protected function resource(): string
    {
        return CareVisitResource::class;
    }
}
