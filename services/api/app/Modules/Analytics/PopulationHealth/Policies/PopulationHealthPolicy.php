<?php

declare(strict_types=1);

namespace App\Modules\Analytics\PopulationHealth\Policies;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/** Platform operations staff read every active workspace's population analytics. */
final class PopulationHealthPolicy
{
    public function __construct(private CapabilityResolver $capabilities) {}

    /**
     * @return list<string>
     */
    public function workspaceIds(User $actor): array
    {
        if (! $this->capabilities->hasPlatformCapability($actor, 'operations.read')) {
            return [];
        }

        /** @var list<string> */
        return DB::table('workspaces')->where('status', 'active')->pluck('id')->all();
    }
}
