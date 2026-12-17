<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\OpenEpisode;
use App\Modules\CareDelivery\CareTransitions\Enums\CareTransitionStatus;
use App\Modules\CareDelivery\CareTransitions\Models\CareTransition;
use App\Modules\CareDelivery\CareTransitions\Requests\StoreCareTransitionRequest;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateCareTransition
{
    public function __construct(private OpenEpisode $episodes, private ProviderWorkspaceQuery $workspaces) {}

    public function handle(StoreCareTransitionRequest $request, User $user): CareTransition
    {
        $episode = $this->episodes->lockFor($user, $request->string('episodeId')->toString());
        $recipient = $request->string('toWorkspaceId')->toString();
        if ($recipient === $episode->workspace_id || $this->workspaces->reviewed()->whereKey($recipient)->doesntExist()) {
            throw ValidationException::withMessages(['toWorkspaceId' => ['Choose another provider that is listed on SwasthoLink.']]);
        }
        abort_if(CareTransition::query()->where('episode_id', $episode->id)
            ->whereIn('status', [CareTransitionStatus::Requested, CareTransitionStatus::Accepted])->exists(), 409, 'This episode is already being handed over.');

        return CareTransition::query()->create([
            'episode_id' => $episode->id,
            'from_workspace_id' => $episode->workspace_id,
            'to_workspace_id' => $recipient,
            'requested_by' => $user->id,
        ]);
    }
}
