<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Actions;

use App\Modules\MedicalResponse\ResponseIncidents\Models\ResponseIncident;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a response incident. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateResponseIncident
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'responseId' => 'response_id',
        'incidentId' => 'incident_id',
        'eventType' => 'event_type',
        'details' => 'details',
        'occurredAt' => 'occurred_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['occurredAt'];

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
    public function handle(array $input, User $actor): ResponseIncident
    {
        $record = new ResponseIncident($this->columns($input));
        $record->reported_by = $actor->id;
        $record->occurred_at ??= now();
        $record->save();

        return $record;
    }
}
