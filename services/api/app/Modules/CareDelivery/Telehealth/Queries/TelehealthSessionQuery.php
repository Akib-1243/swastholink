<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Queries;

use App\Modules\CareDelivery\Telehealth\Models\TelehealthSession;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Only verified clinicians in the consultation's workspace may see a telehealth session.
 */
final class TelehealthSessionQuery
{
    public function __construct(private ProviderAccess $providers) {}

    /**
     * @return Builder<TelehealthSession>
     */
    public function visibleTo(User $actor): Builder
    {
        $workspaceIds = $this->providers->workspaceIds($actor);

        if ($workspaceIds === []) {
            return TelehealthSession::query()->whereRaw('1 = 0');
        }

        return TelehealthSession::query()
            ->with('consultation.encounter.record')
            ->whereHas('consultation.encounter.record', fn (Builder $query): Builder => $query->whereIn('workspace_id', $workspaceIds));
    }
}
