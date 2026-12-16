<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professions\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A healthcare profession. The regulator is the body that licenses it, for example BMDC.
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string|null $regulator_code
 * @property string $status
 * @property int $version
 */
final class Profession extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['code', 'name', 'slug', 'regulator_code', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];
}
