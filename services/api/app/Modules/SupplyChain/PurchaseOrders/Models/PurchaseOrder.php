<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Models;

use App\Modules\SupplyChain\PurchaseOrders\Enums\PurchaseOrderStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A purchase orders moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $approved_by
 * @property Carbon|null $ordered_at
 * @property string|null $ordered_by
 * @property string|null $approved_by
 * @property PurchaseOrderStatus $status
 * @property int $version
 *
 * @method static Builder<PurchaseOrder> open()
 */
final class PurchaseOrder extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'approved_by',
        'ordered_at',
        'ordered_by', 'approved_by',
    ];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => PurchaseOrderStatus::class];
    }

    /**
     * @param  Builder<PurchaseOrder>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', PurchaseOrderStatus::OPEN);
    }
}
