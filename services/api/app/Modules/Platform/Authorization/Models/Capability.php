<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property string $id
 * @property string $code
 * @property string $description
 */
class Capability extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'description'];

    /**
     * Roles that grant this capability.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_capabilities', 'capability_id', 'role_id');
    }
}
