<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Actions;

use App\Modules\Finance\Claims\Models\Claim;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a claim. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateClaim
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'coverageId' => 'coverage_id',
        'invoiceId' => 'invoice_id',
        'currency' => 'currency',
        'claimedMinor' => 'claimed_minor',
        'approvedMinor' => 'approved_minor',
        'rejectionCode' => 'rejection_code',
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
    public function handle(array $input, User $actor): Claim
    {
        $record = new Claim($this->columns($input));
        $record->claim_number = ServerValues::number('CXX');
        $record->save();

        foreach ($input['items'] as $item) {
            $record->items()->create([
                'invoice_item_id' => $item['invoiceItemId'] ?? null,
                'claimed_minor' => $item['claimedMinor'] ?? null,
                'approved_minor' => $item['approvedMinor'] ?? null,
                'rejection_code' => $item['rejectionCode'] ?? null,
            ]);
        }

        return $record;
    }
}
