<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Contracts;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Http\Request;

interface AuditLogger
{
    /**
     * Record an auditable action performed within a request context.
     *
     * @param  string  $action  Stable dotted action identifier.
     * @param  string  $targetType  Entity kind the action was applied to.
     * @param  string|null  $targetId  Identifier of the affected entity.
     * @param  string  $outcome  'success', 'denied', or 'failure'.
     * @param  int|null  $actorUserId  Acting user; defaults to the authenticated user.
     * @param  string|null  $workspaceId  Workspace the action was scoped to.
     * @param  string|null  $reasonCode  Machine-readable reason for a non-success outcome.
     * @param  string|null  $roleCode  Role the action was about.
     */
    public function record(
        Request $request,
        string $action,
        string $targetType,
        ?string $targetId = null,
        string $outcome = 'success',
        ?string $actorUserId = null,
        ?string $workspaceId = null,
        ?string $reasonCode = null,
        ?string $roleCode = null,
    ): AuditEvent;
}
