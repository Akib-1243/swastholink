<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\ContextualAccessService;
use App\Modules\Platform\Authorization\Services\ContinuityGuard;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Events\AccountDeactivated;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

/**
 * Suspend or close an account and end everything it could still use to sign in.
 *
 * AccountService checks the actor and holds the transaction.
 */
final class DeactivateAccount
{
    public function __construct(private ContinuityGuard $guard, private ContextualAccessService $contextual, private AuditService $audit) {}

    public function handle(Request $request, User $user, AccountStatus $next, string $reason): void
    {
        $this->guard->account($user);
        InvitationService::cancel(null, $user->id);
        $this->contextual->withdraw($user->id, endedBy: $request->user()?->id);
        Password::broker()->deleteToken($user);
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->session_epoch++;
        $user->pending_email = null;
        $user->email_change_digest = null;
        $user->email_change_expires_at = null;
        $user->status = $next->value;
        $user->save();
        if ($next === AccountStatus::Closed) {
            $this->audit->record($request, 'account.close', 'user', (string) $user->id, reasonCode: $reason);
        } else {
            $this->audit->record($request, 'account.suspend', 'user', (string) $user->id, reasonCode: $reason);
        }
        DB::afterCommit(static fn () => AccountDeactivated::dispatch($user, $reason));
    }
}
