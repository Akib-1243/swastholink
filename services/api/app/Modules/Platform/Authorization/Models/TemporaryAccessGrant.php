<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\TimeLimitedAccess;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One extra permission for an existing member, for a limited time.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $user_id
 * @property string $reason_code
 * @property Carbon $expires_at
 * @property Carbon|null $ended_at
 * @property string|null $ended_by
 * @property Carbon|null $created_at
 * @property string $capability_code
 * @property string $granted_by
 */
final class TemporaryAccessGrant extends Model
{
    use HasUuids, TimeLimitedAccess;

    /**
     * Permissions that may be lent. Anything that could be used to give access
     * to others, or to reach patient data, is left out on purpose.
     */
    public const array LENDABLE = ['audit.read.workspace', 'workspace.manage'];

    protected $fillable = ['workspace_id', 'user_id', 'capability_code', 'granted_by', 'reason_code', 'expires_at', 'ended_at', 'ended_by'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'ended_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
