<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Policies;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\ExternalSystems\Policies\IntegrationPolicy;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/** Connections follow their system: whoever manages the workspace manages them. */
final class IntegrationConnectionPolicy
{
    public function __construct(private IntegrationPolicy $systems) {}

    /**
     * @return Builder<IntegrationConnection>
     */
    public function managedBy(User $user): Builder
    {
        return IntegrationConnection::query()->with('system')->whereIn('workspace_id', $this->systems->workspaceIds($user));
    }
}
