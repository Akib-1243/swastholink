<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $scope
 */
class Role extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'name', 'scope'];

    /**
     * @return BelongsToMany<Capability, $this>
     */
    public function capabilities(): BelongsToMany
    {
        return $this->belongsToMany(Capability::class, 'role_capabilities', 'role_id', 'capability_id');
    }

    /**
     * Users holding this role at platform scope.
     *
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles', 'role_id', 'user_id');
    }
}
