<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Actions;

use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Records\ServerValues;
use Illuminate\Support\Carbon;

/**
 * Creates a response request. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateResponseRequest
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'patientId' => 'patient_id',
        'callbackPhone' => 'callback_phone_encrypted',
        'locationText' => 'location_text_encrypted',
        'areaId' => 'area_id',
        'latitude' => 'latitude',
        'longitude' => 'longitude',
        'accuracyM' => 'accuracy_m',
        'situationText' => 'situation_text_encrypted',
        'requestedAt' => 'requested_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['requestedAt'];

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
    public function handle(array $input, User $actor): ResponseRequest
    {
        $record = new ResponseRequest($this->columns($input));
        $record->request_number = ServerValues::number('RRX');
        $record->idempotency_key = $input['idempotencyKey'];
        $record->requested_at ??= now();
        $record->save();

        return $record;
    }
}
