<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Actions\CreateCareEpisode;
use App\Modules\CareDelivery\CareEpisodes\Actions\EndCareEpisode;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareEpisodeStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareEpisode;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareEpisodeQuery;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Requests\StoreCareEpisodeRequest;
use App\Modules\CareDelivery\CareEpisodes\Resources\CareEpisodeResource;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareEpisodeController extends CareRecordController
{
    public function __construct(CareEpisodeQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareEpisodeRequest $request, CreateCareEpisode $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** Starts a planned episode, or goes on after a hold. */
    public function activate(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEpisodeStatus::Active);
    }

    public function hold(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEpisodeStatus::OnHold);
    }

    public function complete(ChangeCareStatusRequest $request, string $id, EndCareEpisode $end): JsonResponse
    {
        /** @var CareEpisode $episode */
        $episode = $this->find($request, $id);

        return $this->move($request, $episode, CareEpisodeStatus::Completed, fn (): array => $end->changes($episode));
    }

    public function cancel(ChangeCareStatusRequest $request, string $id, EndCareEpisode $end): JsonResponse
    {
        /** @var CareEpisode $episode */
        $episode = $this->find($request, $id);

        return $this->move($request, $episode, CareEpisodeStatus::Cancelled, fn (): array => $end->changes($episode));
    }

    protected function resource(): string
    {
        return CareEpisodeResource::class;
    }
}
