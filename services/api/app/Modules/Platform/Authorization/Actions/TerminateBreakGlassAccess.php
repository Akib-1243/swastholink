<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Policies\BreakGlassAccessPolicy;
use App\Modules\Platform\Authorization\Services\BreakGlassAccessService;
use Illuminate\Http\Request;

/**
 * End emergency access early.
 */
final class TerminateBreakGlassAccess
{
    public function __construct(private BreakGlassAccessService $emergency, private BreakGlassAccessPolicy $policy, private AuditService $audit) {}

    public function handle(Request $request, string $id): void
    {
        $this->emergency->ensureEnabled();
        $access = BreakGlassAccess::query()->active()->lockForUpdate()->findOrFail($id);
        abort_unless($this->policy->terminate($request->user(), $access), 403);
        $access->update(['ended_at' => now(), 'ended_by' => $request->user()->id]);
        $this->audit->record($request, 'emergency_access.end', 'emergency_access', $access->id, workspaceId: $access->workspace_id);
    }
}
