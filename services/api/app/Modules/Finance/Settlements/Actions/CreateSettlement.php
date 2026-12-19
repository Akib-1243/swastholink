<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Actions;

use App\Modules\Finance\Settlements\Models\Settlement;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a settlement. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateSettlement
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'gateway' => 'gateway',
        'gatewayRef' => 'gateway_ref',
        'grossMinor' => 'gross_minor',
        'feeMinor' => 'fee_minor',
        'netMinor' => 'net_minor',
        'currency' => 'currency',
        'periodStart' => 'period_start',
        'periodEnd' => 'period_end',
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
    public function handle(array $input, User $actor): Settlement
    {
        $record = new Settlement($this->columns($input));

        $record->save();

        return $record;
    }
}
