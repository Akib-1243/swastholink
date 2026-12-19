<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Models;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $workspace_id
 * @property string $user_id
 * @property string $status
 * @property Carbon|null $joined_at
 */
class Membership extends Model
{
    use HasUuids;

    protected $fillable = ['workspace_id', 'user_id', 'status', 'joined_at', 'department_id', 'job_title'];

    /** @param Builder<Membership> $query */
    public function scopeEligible(Builder $query): void
    {
        $query->where('memberships.status', 'active')
            ->whereHas('user', fn ($q) => $q->where('status', 'active')->whereNotNull('email_verified_at'))
            ->whereHas('workspace', fn ($q) => $q->where('status', 'active')->where(fn ($q) => $q->whereNull('organization_id')
                ->orWhereHas('organization', fn ($org) => $org->where('status', 'active'))))
            ->whereHas('roles', fn ($q) => $q->where('scope', 'workspace')->whereHas('capabilities', fn ($cap) => $cap->where('code', 'workspace.read')));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'membership_roles', 'membership_id', 'role_id');
    }
}
