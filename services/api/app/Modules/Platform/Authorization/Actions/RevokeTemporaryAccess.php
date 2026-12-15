<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Models\TemporaryAccessGrant;
use App\Modules\Platform\Memberships\Models\Membership;
use Illuminate\Http\Request;

/**
 * End lent access before its time.
 */
final class RevokeTemporaryAccess
{
    public function __construct(private AuditService $audit) {}

    public function handle(Request $request, string $id): void
    {
        $grant = TemporaryAccessGrant::query()->active()->lockForUpdate()->findOrFail($id);
        abort_unless($request->user()->can('create', [Membership::class, $grant->workspace_id]), 403);
        $grant->update(['ended_at' => now(), 'ended_by' => $request->user()->id]);
        $this->audit->record($request, 'temporary_access.revoke', 'temporary_access', $grant->id, workspaceId: $grant->workspace_id);
    }
}
