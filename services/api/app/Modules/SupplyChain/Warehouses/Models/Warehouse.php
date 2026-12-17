<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Models;

use App\Modules\SupplyChain\Warehouses\Enums\WarehouseStatus;
use App\Modules\SupplyChain\Warehouses\Enums\WarehouseType;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A place where a workspace keeps stock.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $facility_id
 * @property string $code
 * @property string $name
 * @property WarehouseType $warehouse_type
 * @property WarehouseStatus $status
 * @property int $version
 */
final class Warehouse extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['workspace_id', 'facility_id', 'code', 'name', 'warehouse_type', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['warehouse_type' => WarehouseType::class, 'status' => WarehouseStatus::class];
    }
}
