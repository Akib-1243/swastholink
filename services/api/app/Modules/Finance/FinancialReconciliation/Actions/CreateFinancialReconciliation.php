<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReconciliation\Actions;

use App\Modules\Finance\FinancialReconciliation\Models\FinancialReconciliation;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a financial reconciliation. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateFinancialReconciliation
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'settlementId' => 'settlement_id',
        'periodStart' => 'period_start',
        'periodEnd' => 'period_end',
        'expectedMinor' => 'expected_minor',
        'actualMinor' => 'actual_minor',
        'currency' => 'currency',
        'notes' => 'notes',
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
    public function handle(array $input, User $actor): FinancialReconciliation
    {
        $record = new FinancialReconciliation($this->columns($input));
        $record->prepared_by = $actor->id;
        $record->save();

        return $record;
    }
}
