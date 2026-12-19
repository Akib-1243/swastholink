<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Receiving\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Receiving\Models\Receipt;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a receipt. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateReceipt
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'purchaseOrderId' => 'purchase_order_id',
        'warehouseId' => 'warehouse_id',
        'supplierInvoiceRef' => 'supplier_invoice_ref',
        'receivedAt' => 'received_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['receivedAt'];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): Receipt
    {
        $record = new Receipt($this->columns($input));
        $record->receipt_number = ServerValues::number('RXX');
        $record->received_by = $actor->id;
        $record->received_at ??= now();
        $record->save();

        foreach ($input['items'] as $item) {
            $record->items()->create([
                'purchase_order_item_id' => $item['purchaseOrderItemId'] ?? null,
                'batch_id' => $item['batchId'] ?? null,
                'quantity' => $item['quantity'] ?? null,
                'rejected_quantity' => $item['rejectedQuantity'] ?? null,
                'movement_id' => $item['movementId'] ?? null,
            ]);
        }

        return $record;
    }
}
