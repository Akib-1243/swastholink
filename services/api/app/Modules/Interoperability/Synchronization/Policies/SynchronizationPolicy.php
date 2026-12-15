<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Policies;

use App\Modules\Interoperability\ConnectionManagement\Policies\IntegrationConnectionPolicy;
use App\Modules\Interoperability\Synchronization\Models\SynchronizationRun;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/** Runs follow their connection. */
final class SynchronizationPolicy
{
    public function __construct(private IntegrationConnectionPolicy $connections) {}

    /**
     * @return Builder<SynchronizationRun>
     */
    public function managedBy(User $user): Builder
    {
        return SynchronizationRun::query()->whereIn('connection_id', $this->connections->managedBy($user)->select('id'));
    }
}
