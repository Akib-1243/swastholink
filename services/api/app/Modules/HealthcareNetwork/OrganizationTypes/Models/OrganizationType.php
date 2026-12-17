<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string $status
 * @property int $version
 */
final class OrganizationType extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['code', 'name', 'slug', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];
}
