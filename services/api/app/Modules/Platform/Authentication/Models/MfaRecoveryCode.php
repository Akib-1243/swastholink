<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One recovery code of a user's authenticator (gap G-22). Only the SHA-256 digest is kept; each code works once.
 *
 * @property string $id
 * @property string $user_id
 * @property string $code_digest
 * @property Carbon|null $used_at
 * @property Carbon|null $created_at
 */
final class MfaRecoveryCode extends Model
{
    use HasUuids;

    public const null UPDATED_AT = null;

    protected $table = 'mfa_recovery_codes';

    protected $fillable = ['user_id', 'code_digest', 'used_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['used_at' => 'datetime'];
    }
}
