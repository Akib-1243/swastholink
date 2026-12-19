<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Actions;

use App\Modules\MedicalResponse\MedicalHandovers\Models\MedicalHandover;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a medical handover. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateMedicalHandover
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'transferId' => 'transfer_id',
        'responseId' => 'response_id',
        'summaryRecordId' => 'summary_record_id',
        'documentId' => 'document_id',
        'offeredAt' => 'offered_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['offeredAt'];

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
    public function handle(array $input, User $actor): MedicalHandover
    {
        $record = new MedicalHandover($this->columns($input));
        $record->handed_by = $actor->id;
        $record->offered_at ??= now();
        $record->save();

        return $record;
    }
}
