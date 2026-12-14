<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A named capability that a role may grant.
 *
 * The `permissions` table was consolidated into `capabilities`; this model is
 * kept as the domain vocabulary for a single grantable permission.
 *
 * @property string $id
 * @property string $code
 * @property string $description
 */
class Permission extends Model
{
    use HasUuids;

    protected $table = 'capabilities';

    protected $fillable = ['code', 'description'];
}
