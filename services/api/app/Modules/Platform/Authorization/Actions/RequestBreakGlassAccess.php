<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Actions;

use App\Modules\Platform\Authorization\Events\BreakGlassAccessGranted;
use App\Modules\Platform\Authorization\Exceptions\InvalidRoleAssignmentException;
use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Policies\BreakGlassAccessPolicy;
use App\Modules\Platform\Authorization\Services\BreakGlassAccessService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;

/**
 * Open emergency access at once. Nobody approves it first, so it is always
 * short, audited and announced to the security team.
 */
final class RequestBreakGlassAccess
{
    public function __construct(private BreakGlassAccessService $emergency, private BreakGlassAccessPolicy $policy) {}

    public function handle(Request $request, string $workspaceId, string $reason, string $justification, int $minutes): BreakGlassAccess
    {
        $this->emergency->ensureEnabled();
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->request($actor, $workspaceId), 403);
        if ($this->emergency->isActive($actor, $workspaceId)) {
            throw new InvalidRoleAssignmentException('You already have emergency access in this workspace.');
        }
        $access = BreakGlassAccess::query()->create([
            'workspace_id' => $workspaceId, 'user_id' => $actor->id, 'reason_code' => $reason,
            'justification' => $justification, 'expires_at' => now()->addMinutes($minutes),
        ]);
        BreakGlassAccessGranted::dispatch($access);

        return $access;
    }
}
