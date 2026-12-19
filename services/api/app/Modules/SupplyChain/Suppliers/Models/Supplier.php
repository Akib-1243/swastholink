<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Models;

use App\Modules\SupplyChain\Suppliers\Enums\SupplierStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A suppliers moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property SupplierStatus $status
 * @property int $version
 *
 * @method static Builder<Supplier> open()
 */
final class Supplier extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'suppliers';

    protected $fillable = [
        'workspace_id', 'status', 'version',


    ];

    protected $attributes = ['status' => 'pending', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => SupplierStatus::class];
    }

    /**
     * @param  Builder<Supplier>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', SupplierStatus::OPEN);
    }
}
