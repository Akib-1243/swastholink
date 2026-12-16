<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareTransitions\Actions\CreateCareTransition;
use App\Modules\CareDelivery\CareTransitions\Enums\CareTransitionStatus;
use App\Modules\CareDelivery\CareTransitions\Models\CareTransition;
use App\Modules\CareDelivery\CareTransitions\Policies\CareTransitionPolicy;
use App\Modules\CareDelivery\CareTransitions\Queries\CareTransitionQuery;
use App\Modules\CareDelivery\CareTransitions\Requests\StoreCareTransitionRequest;
use App\Modules\CareDelivery\CareTransitions\Resources\CareTransitionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class CareTransitionController extends CareRecordController
{
    public function __construct(CareTransitionQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private CareTransitionPolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareTransitionRequest $request, CreateCareTransition $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function accept(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->answer($request, $id, CareTransitionStatus::Accepted);
    }

    public function decline(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->answer($request, $id, CareTransitionStatus::Declined);
    }

    /** The new workspace has taken over. The old episode stays with the workspace that wrote it. */
    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareTransitionStatus::Completed);
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareTransitionStatus::Cancelled);
    }

    /** The workspace that asked cancels. Every other step is for the workspace that was asked. */
    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        if ($next === CareTransitionStatus::Cancelled) {
            parent::authorizeStep($user, $record, $next);

            return;
        }
        /** @var CareTransition $record */
        abort_unless($this->policy->answer($user, $record), 403, 'Only the workspace that was asked can do this.');
    }

    protected function resource(): string
    {
        return CareTransitionResource::class;
    }

    private function answer(ChangeCareStatusRequest $request, string $id, CareTransitionStatus $answer): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), $answer,
            fn (): array => ['answered_by' => $this->user($request)->id, 'answered_at' => now()]);
    }
}
