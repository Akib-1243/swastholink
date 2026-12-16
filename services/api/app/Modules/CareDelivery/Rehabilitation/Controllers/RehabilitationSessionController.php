<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\CareDelivery\Rehabilitation\Actions\CreateRehabilitationSession;
use App\Modules\CareDelivery\Rehabilitation\Enums\RehabilitationSessionStatus;
use App\Modules\CareDelivery\Rehabilitation\Models\RehabilitationSession;
use App\Modules\CareDelivery\Rehabilitation\Queries\RehabilitationSessionQuery;
use App\Modules\CareDelivery\Rehabilitation\Requests\CompleteRehabilitationSessionRequest;
use App\Modules\CareDelivery\Rehabilitation\Requests\StoreRehabilitationSessionRequest;
use App\Modules\CareDelivery\Rehabilitation\Resources\RehabilitationSessionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class RehabilitationSessionController extends CareRecordController
{
    public function __construct(RehabilitationSessionQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreRehabilitationSessionRequest $request, CreateRehabilitationSession $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function complete(CompleteRehabilitationSessionRequest $request, string $id, CareReferences $references): JsonResponse
    {
        /** @var RehabilitationSession $session */
        $session = $this->find($request, $id);

        return $this->move($request, $session, RehabilitationSessionStatus::Completed, function () use ($request, $session, $references): array {
            $note = $request->validated('noteRecordId');
            if ($note !== null) {
                $references->note($this->user($request), $note, $session->patientId(), $session->workspaceId());
            }

            return ['note_record_id' => $note];
        });
    }

    public function miss(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var RehabilitationSession $session */
        $session = $this->find($request, $id);

        return $this->move($request, $session, RehabilitationSessionStatus::Missed, function () use ($session): array {
            abort_if($session->scheduled_at->isFuture(), 409, 'The time of this session has not come yet. Cancel it instead.');

            return [];
        });
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), RehabilitationSessionStatus::Cancelled);
    }

    protected function resource(): string
    {
        return RehabilitationSessionResource::class;
    }
}
