<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Models;

use App\Modules\Platform\Audit\Models\AuditLog;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Sign-in attempts on an account, successful or not, read from the audit history.
 */
final class LoginHistory extends AuditLog
{
    /**
     * @param  Builder<LoginHistory>  $query
     */
    public function scopeForAccount(Builder $query, User $user): void
    {
        $query->whereIn('action', ['auth.login', 'auth.login.suspicious'])
            ->where('target_type', 'user')->where('target_id', (string) $user->id);
    }
}
