<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a requisition. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateRequisition
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'caseId' => 'case_id',
        'workspaceId' => 'workspace_id',
        'warehouseId' => 'warehouse_id',
        'neededOn' => 'needed_on',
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
    public function handle(array $input, User $actor): Requisition
    {
        $record = new Requisition($this->columns($input));
        $record->requisition_number = ServerValues::number('RXX');
        $record->requested_by = $actor->id;
        $record->save();

        return $record;
    }
}
