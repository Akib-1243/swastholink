<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\ServiceCatalog\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A kind of service, such as a general consultation. It does not say who provides it.
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $status
 * @property int $version
 * @property string|null $icon_key
 */
final class HealthcareService extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'service_catalog';

    protected $fillable = ['code', 'name', 'slug', 'description', 'status', 'icon_key'];

    protected $attributes = ['status' => 'active', 'version' => 1];
}
