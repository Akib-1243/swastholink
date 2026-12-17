<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Models;

use App\Modules\HealthcareOperations\QueueManagement\Enums\QueueTicketStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient's place in a department's queue.
 *
 * The ticket belongs to a workspace, so only the people who work in that
 * workspace may act on it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $department_id
 * @property string $patient_id
 * @property string|null $appointment_id
 * @property string|null $check_in_point_id
 * @property \Illuminate\Support\Carbon $service_date
 * @property int $ticket_number
 * @property string $priority
 * @property QueueTicketStatus $status
 * @property \Illuminate\Support\Carbon $checked_in_at
 * @property \Illuminate\Support\Carbon|null $called_at
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property int $version
 */
final class QueueTicket extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'department_id', 'patient_id', 'appointment_id', 'check_in_point_id',
        'service_date', 'ticket_number', 'priority', 'status', 'checked_in_at', 'called_at', 'finished_at'];

    protected $attributes = ['status' => 'waiting', 'priority' => 'normal', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'service_date' => 'immutable_date',
            'checked_in_at' => 'immutable_datetime',
            'called_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
            'status' => QueueTicketStatus::class,
        ];
    }
}
