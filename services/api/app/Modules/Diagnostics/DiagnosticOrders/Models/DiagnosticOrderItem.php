<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Models;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One test of an order. It never changes after the order is placed.
 *
 * @property string $id
 * @property string $order_id
 * @property int $position
 * @property string $test_id
 * @property-read DiagnosticOrder $order
 * @property-read DiagnosticTest $test
 */
final class DiagnosticOrderItem extends Model
{
    use HasUuids;

    protected $fillable = ['position', 'test_id'];

    /**
     * @return BelongsTo<DiagnosticOrder, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(DiagnosticOrder::class, 'order_id');
    }

    /**
     * @return BelongsTo<DiagnosticTest, $this>
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(DiagnosticTest::class, 'test_id');
    }
}
