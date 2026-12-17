<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\PersonalHealth\MaternalHealth\Actions\CreateMaternalHealthEpisode;
use App\Modules\PersonalHealth\MaternalHealth\Enums\MaternalEpisodeStatus;
use App\Modules\PersonalHealth\MaternalHealth\Models\MaternalHealthEpisode;
use App\Modules\PersonalHealth\MaternalHealth\Policies\MaternalHealthEpisodePolicy;
use App\Modules\PersonalHealth\MaternalHealth\Queries\MaternalHealthEpisodeQuery;
use App\Modules\PersonalHealth\MaternalHealth\Requests\EndMaternalHealthEpisodeRequest;
use App\Modules\PersonalHealth\MaternalHealth\Requests\StoreMaternalHealthEpisodeRequest;
use App\Modules\PersonalHealth\MaternalHealth\Resources\MaternalHealthEpisodeResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class MaternalHealthEpisodeController extends CareRecordController
{
    public function __construct(MaternalHealthEpisodeQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private MaternalHealthEpisodePolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreMaternalHealthEpisodeRequest $request, CreateMaternalHealthEpisode $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** The baby was born. */
    public function complete(EndMaternalHealthEpisodeRequest $request, string $id): JsonResponse
    {
        return $this->finish($request, $id, MaternalEpisodeStatus::Completed);
    }

    /** The pregnancy ended in another way, or somebody else goes on with the care. */
    public function end(EndMaternalHealthEpisodeRequest $request, string $id): JsonResponse
    {
        return $this->finish($request, $id, MaternalEpisodeStatus::Ended);
    }

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        abort_unless($this->policy->write($user, $record->patientId(), $record->workspaceId()), 403, 'The patient has not agreed that this workspace adds conditions.');
    }

    protected function resource(): string
    {
        return MaternalHealthEpisodeResource::class;
    }

    private function finish(EndMaternalHealthEpisodeRequest $request, string $id, MaternalEpisodeStatus $next): JsonResponse
    {
        /** @var MaternalHealthEpisode $episode */
        $episode = $this->find($request, $id);

        return $this->move($request, $episode, $next, function () use ($request, $episode): array {
            $endedOn = $request->validated('endedOn') ?? now('Asia/Dhaka')->toDateString();
            if ($endedOn < $episode->started_on->toDateString()) {
                throw ValidationException::withMessages(['endedOn' => ['This is before the care started.']]);
            }

            return ['outcome_code' => $request->validated('outcomeCode'), 'ended_on' => $endedOn];
        });
    }
}
