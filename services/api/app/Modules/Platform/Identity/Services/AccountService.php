<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Services;

use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Enums\AccountStatus;
use App\Modules\Platform\Identity\Events\AccountDeactivated;
use App\Modules\Platform\Identity\Events\AccountReactivated;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AccountService
{
    /**
     * Suspend an account and invalidate every one of its sessions.
     */
    public function suspend(User $user, string $reasonCode): User
    {
        return DB::transaction(function () use ($user, $reasonCode): User {
            $user->status = AccountStatus::Suspended->value;
            $user->session_epoch = ((int) $user->session_epoch) + 1;
            $user->save();

            $this->purgeSessions($user);

            AuditEvent::query()->create([
                'actor_user_id' => null,
                'workspace_id' => null,
                'action' => 'account.suspend',
                'target_type' => 'user',
                'target_id' => (string) $user->id,
                'outcome' => 'success',
                'correlation_id' => (string) Str::uuid(),
                'request_id' => null,
                'ip_address' => null,
                'user_agent' => null,
                'reason_code' => $reasonCode,
                'occurred_at' => now(),
            ]);

            AccountDeactivated::dispatch($user->refresh(), $reasonCode);

            return $user->refresh();
        });
    }

    /**
     * Close an account permanently and invalidate every one of its sessions.
     */
    public function close(User $user): User
    {
        return DB::transaction(function () use ($user): User {
            $user->status = AccountStatus::Closed->value;
            $user->session_epoch = ((int) $user->session_epoch) + 1;
            $user->save();

            $this->purgeSessions($user);

            return $user->refresh();
        });
    }

    /**
     * Restore a suspended account to active without resetting its session epoch.
     */
    public function reactivate(User $user): User
    {
        $user->status = AccountStatus::Active->value;
        $user->save();

        AccountReactivated::dispatch($user->refresh());

        return $user->refresh();
    }

    /**
     * Delete every persisted session row belonging to the user.
     */
    public function purgeSessions(User $user): int
    {
        if (config('session.driver') !== 'database') {
            return 0;
        }

        return DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->delete();
    }
}
