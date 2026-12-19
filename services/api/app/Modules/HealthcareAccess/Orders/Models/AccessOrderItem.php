<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line on an order.
 *
 * @property string $id
 * @property string $order_id
 * @property string|null $service_id
 * @property string $description
 * @property int $quantity
 * @property int $unit_price_minor
 * @property int $total_minor
 */
final class AccessOrderItem extends Model
{
    use HasUuids;

    protected $fillable = ['order_id', 'service_id', 'description', 'quantity', 'unit_price_minor', 'total_minor', 'service_offering_id', 'test_offering_id', 'unit_minor', 'discount_minor', 'product_id'];

    protected $table = 'access_order_items';

    protected $attributes = ['quantity' => 1, 'unit_price_minor' => 0, 'total_minor' => 0];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price_minor' => 'integer',
        'total_minor' => 'integer',
        'unit_minor' => 'integer',
        'discount_minor' => 'integer',
    ];

    /**
     * @return BelongsTo<AccessOrder, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(AccessOrder::class, 'order_id');
    }
}
