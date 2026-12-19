<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Distribution\Models\DistributionOrder;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a distribution order. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateDistributionOrder
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'warehouseId' => 'warehouse_id',
        'recipientId' => 'recipient_id',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = [];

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
    public function handle(array $input, User $actor): DistributionOrder
    {
        $record = new DistributionOrder($this->columns($input));
        $record->order_number = ServerValues::number('DOX');
        $record->requested_by = $actor->id;
        $record->save();

        foreach ($input['items'] as $item) {
            $record->items()->create([
                'batch_id' => $item['batchId'] ?? null,
                'quantity' => $item['quantity'] ?? null,
            ]);
        }

        return $record;
    }
}
