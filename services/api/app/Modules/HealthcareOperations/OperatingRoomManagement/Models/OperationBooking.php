<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OperatingRoomManagement\Models;

use App\Modules\HealthcareOperations\OperatingRoomManagement\Enums\OperationBookingStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient's booking for an operation.
 *
 * The booking belongs to the room it will happen in, and through the room to
 * the facility and its workspace.
 *
 * @property string $id
 * @property string $room_id
 * @property string $patient_id
 * @property string|null $stay_id
 * @property string|null $encounter_id
 * @property string $lead_professional_id
 * @property string $procedure_display
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property \Illuminate\Support\Carbon|null $actual_started_at
 * @property \Illuminate\Support\Carbon|null $actual_ended_at
 * @property string|null $consent_document_id
 * @property OperationBookingStatus $status
 * @property int $version
 */
final class OperationBooking extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['room_id', 'patient_id', 'stay_id', 'encounter_id', 'lead_professional_id',
        'procedure_display', 'starts_at', 'ends_at', 'actual_started_at', 'actual_ended_at',
        'consent_document_id', 'status'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'actual_started_at' => 'immutable_datetime',
            'actual_ended_at' => 'immutable_datetime',
            'status' => OperationBookingStatus::class,
        ];
    }
}
