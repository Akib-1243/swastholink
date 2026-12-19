<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $invoice_id
 * @property string $description
 * @property int $quantity
 * @property int $unit_price_minor
 * @property int $tax_minor
 * @property int $total_minor
 * @property int $version
 */
final class InvoiceItem extends Model
{
    use HasUuids;

    protected $fillable = ['invoice_id', 'description', 'quantity', 'unit_price_minor', 'tax_minor', 'total_minor', 'charge_id', 'position', 'unit_minor', 'discount_minor', 'tax_rate_id', 'line_minor'];

    protected $table = 'invoice_items';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price_minor' => 'integer',
        'tax_minor' => 'integer',
        'total_minor' => 'integer',
        'version' => 'integer',
        'position' => 'integer',
        'unit_minor' => 'integer',
        'discount_minor' => 'integer',
        'line_minor' => 'integer',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
