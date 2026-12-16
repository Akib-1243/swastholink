<?php

declare(strict_types=1);

namespace App\Modules\Platform\Locations\Models;

use App\Modules\Platform\MasterData\Models\AdministrativeArea;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A place where an organization works.
 *
 * @property string $id
 * @property string $organization_id
 * @property string|null $facility_id
 * @property string $name
 * @property string|null $area_id
 * @property string|null $address_line
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string $status
 * @property int $version
 */
final class Location extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['organization_id', 'facility_id', 'name', 'area_id', 'address_line', 'latitude', 'longitude', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return BelongsTo<AdministrativeArea, $this>
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(AdministrativeArea::class, 'area_id');
    }
}
