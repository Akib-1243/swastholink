<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One authenticator enrolment of a user (gap G-22). The secret is encrypted and never returned after setup.
 *
 * @property string $id
 * @property string $user_id
 * @property string $method_type
 * @property string $secret_encrypted
 * @property Carbon|null $confirmed_at
 * @property int|null $last_used_step
 * @property Carbon|null $disabled_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class MfaMethod extends Model
{
    use HasUuids;

    public const string TOTP = 'totp';

    protected $table = 'mfa_methods';

    protected $fillable = ['user_id', 'method_type', 'secret_encrypted', 'confirmed_at', 'last_used_step', 'disabled_at'];

    protected $hidden = ['secret_encrypted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'secret_encrypted' => 'encrypted',
            'confirmed_at' => 'datetime',
            'disabled_at' => 'datetime',
            'last_used_step' => 'integer',
        ];
    }
}
