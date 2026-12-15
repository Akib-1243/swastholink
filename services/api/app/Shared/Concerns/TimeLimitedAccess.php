<?php

declare(strict_types=1);

namespace App\Shared\Concerns;

use App\Modules\Platform\Authorization\Enums\AccessGrantStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * Access that stops by itself at `expires_at`, or earlier when someone ends it.
 *
 * Expiry is checked whenever access is used, so it never waits for a job.
 */
trait TimeLimitedAccess
{
    /**
     * @param  Builder<static>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('ended_at')->where('expires_at', '>', now());
    }

    /**
     * Past its expiry but not closed yet.
     *
     * @param  Builder<static>  $query
     */
    public function scopeLapsed(Builder $query): void
    {
        $query->whereNull('ended_at')->where('expires_at', '<=', now());
    }

    public function status(): AccessGrantStatus
    {
        return match (true) {
            $this->ended_at === null && $this->expires_at->isFuture() => AccessGrantStatus::Active,
            $this->ended_by !== null => AccessGrantStatus::Revoked,
            default => AccessGrantStatus::Expired,
        };
    }
}
