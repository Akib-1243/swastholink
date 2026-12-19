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
 * A clinician's recorded claim that an emergency needs faster access.
 *
 * It gives no permission by itself. The domain that owns the record decides
 * whether an active claim is enough to open it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $user_id
 * @property string $reason_code
 * @property Carbon $expires_at
 * @property Carbon|null $ended_at
 * @property string|null $ended_by
 * @property Carbon|null $created_at
 * @property string $justification
 */
final class BreakGlassAccess extends Model
{
    use HasUuids, TimeLimitedAccess;

    protected $table = 'break_glass_accesses';

    protected $fillable = ['workspace_id', 'user_id', 'reason_code', 'justification', 'expires_at', 'ended_at', 'ended_by'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        // Free text can describe a patient, so it is never stored readable.
        return ['expires_at' => 'datetime', 'ended_at' => 'datetime', 'justification' => 'encrypted'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
