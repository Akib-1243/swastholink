<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Models;

use App\Modules\Platform\Authentication\Enums\DeviceTrustStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A browser and operating system an account has signed in from.
 *
 * Version numbers are ignored, so a browser update is not a new device. This is
 * a hint for alerts and never proves who someone is.
 *
 * @property string $id
 * @property string $user_id
 * @property string $label
 * @property int $sign_in_count
 * @property Carbon $last_seen_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 */
final class Device extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'label', 'sign_in_count', 'last_seen_at', 'revoked_at', 'platform'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime', 'revoked_at' => 'datetime', 'sign_in_count' => 'integer', 'push_token_encrypted' => 'encrypted'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trustStatus(): DeviceTrustStatus
    {
        return match (true) {
            $this->revoked_at !== null => DeviceTrustStatus::Revoked,
            $this->sign_in_count > 1 => DeviceTrustStatus::Trusted,
            default => DeviceTrustStatus::Untrusted,
        };
    }
}
