<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Audit events seen from the side of the person who caused them.
 */
final class SecurityEvent extends AuditLog
{
    /**
     * @param  Builder<SecurityEvent>  $query
     */
    public function scopeCausedBy(Builder $query, User $user): void
    {
        $query->where('actor_user_id', $user->id)->orderByDesc('occurred_at')->orderByDesc('id');
    }
}
