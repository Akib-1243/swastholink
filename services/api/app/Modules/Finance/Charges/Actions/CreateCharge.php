<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Actions;

use App\Modules\Finance\Charges\Models\Charge;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a charge. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateCharge
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'patientId' => 'patient_id',
        'workspaceId' => 'workspace_id',
        'billingAccountId' => 'billing_account_id',
        'encounterId' => 'encounter_id',
        'stayId' => 'stay_id',
        'orderItemId' => 'order_item_id',
        'diagnosticOrderItemId' => 'diagnostic_order_item_id',
        'dispenseId' => 'dispense_id',
        'description' => 'description',
        'quantity' => 'quantity',
        'unitMinor' => 'unit_minor',
        'amountMinor' => 'amount_minor',
        'currency' => 'currency',
        'chargedAt' => 'charged_at',
        'voidReasonCode' => 'void_reason_code',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['chargedAt'];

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
    public function handle(array $input, User $actor): Charge
    {
        $record = new Charge($this->columns($input));
        $record->created_by = $actor->id;
        $record->save();

        return $record;
    }
}
