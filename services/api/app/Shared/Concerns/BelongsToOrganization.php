<?php

declare(strict_types=1);

namespace App\Shared\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Reusable tenant-scoping helper for organization-owned models.
 * Ensures explicit organization_id binding on tenant queries per SCHEMA.md and SECURITY.md.
 */
trait BelongsToOrganization
{
    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForOrganization(Builder $query, string $organizationId): Builder
    {
        return $query->where($this->getTable().'.organization_id', $organizationId);
    }
}
