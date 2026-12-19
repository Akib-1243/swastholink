<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A platform-scope role assignment.
 *
 * Backed by the `user_roles` pivot table.
 *
 * @property string $id
 * @property string $user_id
 * @property string $role_id
 */
class RoleAssignment extends Model
{
    use HasUuids;

    protected $table = 'user_roles';

    public $timestamps = true;

    protected $fillable = ['user_id', 'role_id'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
