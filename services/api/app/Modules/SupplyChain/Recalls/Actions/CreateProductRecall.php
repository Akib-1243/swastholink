<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Recalls\Models\ProductRecall;
use Illuminate\Support\Carbon;

/**
 * Creates a product recall. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateProductRecall
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'batchId' => 'batch_id',
        'reference' => 'reference',
        'reason' => 'reason',
        'severity' => 'severity',
        'initiatedAt' => 'initiated_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['initiatedAt'];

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
    public function handle(array $input, User $actor): ProductRecall
    {
        $record = new ProductRecall($this->columns($input));
        $record->initiated_by = $actor->id;
        $record->initiated_at ??= now();
        $record->save();

        return $record;
    }
}
