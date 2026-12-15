<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Models;

use App\Modules\Platform\Authentication\Enums\AccountRecoveryStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * An open password reset. Laravel's password broker creates and consumes these,
 * so a completed reset has no row.
 *
 * @property string $email
 * @property Carbon|null $created_at
 */
final class AccountRecoveryRequest extends Model
{
    protected $table = 'password_reset_tokens';

    protected $primaryKey = 'email';

    protected $keyType = 'string';

    public $incrementing = false;

    public const UPDATED_AT = null;

    protected $hidden = ['token'];

    public static function expiryMinutes(): int
    {
        return (int) config('auth.passwords.users.expire', 30);
    }

    /**
     * @param  Builder<AccountRecoveryRequest>  $query
     */
    public function scopeExpired(Builder $query): void
    {
        $query->where('created_at', '<', now()->subMinutes(self::expiryMinutes()));
    }

    public function status(): AccountRecoveryStatus
    {
        return $this->created_at !== null && $this->created_at->gte(now()->subMinutes(self::expiryMinutes()))
            ? AccountRecoveryStatus::Pending : AccountRecoveryStatus::Expired;
    }
}
