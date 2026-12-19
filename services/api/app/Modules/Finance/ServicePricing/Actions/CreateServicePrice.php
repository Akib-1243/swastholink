<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Actions;

use App\Modules\Finance\ServicePricing\Models\ServicePrice;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a service price. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateServicePrice
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'serviceOfferingId' => 'service_offering_id',
        'testOfferingId' => 'test_offering_id',
        'packageId' => 'package_id',
        'amountMinor' => 'amount_minor',
        'currency' => 'currency',
        'effectiveFrom' => 'effective_from',
        'effectiveUntil' => 'effective_until',
        'productId' => 'product_id',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['effectiveFrom', 'effectiveUntil'];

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
    public function handle(array $input, User $actor): ServicePrice
    {
        $record = new ServicePrice($this->columns($input));
        $record->created_by = $actor->id;
        $record->save();

        return $record;
    }
}
