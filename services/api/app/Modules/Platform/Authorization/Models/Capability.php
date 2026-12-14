<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $code
 * @property string $description
 */
class Capability extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'description'];
}
