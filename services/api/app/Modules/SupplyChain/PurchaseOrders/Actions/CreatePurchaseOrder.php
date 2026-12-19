<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\PurchaseOrders\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\PurchaseOrders\Models\PurchaseOrder;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a purchase order. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreatePurchaseOrder
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'caseId' => 'case_id',
        'requisitionId' => 'requisition_id',
        'supplierId' => 'supplier_id',
        'currency' => 'currency',
        'totalMinor' => 'total_minor',
        'orderedAt' => 'ordered_at',
        'expectedOn' => 'expected_on',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['orderedAt'];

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
    public function handle(array $input, User $actor): PurchaseOrder
    {
        $record = new PurchaseOrder($this->columns($input));
        $record->order_number = ServerValues::number('POX');
        $record->ordered_by = $actor->id;
        $record->save();

        return $record;
    }
}
