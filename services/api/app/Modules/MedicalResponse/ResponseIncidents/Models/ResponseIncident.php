<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Models;

use App\Modules\MedicalResponse\ResponseIncidents\Enums\ResponseIncidentStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `response_incidents`.
 *
 * @property string $id
 * @property string $response_id
 * @property string|null $incident_id
 * @property string $event_type
 * @property string|null $details
 * @property string $reported_by
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property ResponseIncidentStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ResponseIncident extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'response_incidents';

    protected $fillable = [
        'response_id',
        'incident_id',
        'event_type',
        'details',
        'reported_by',
        'occurred_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'version' => 'integer',
            'status' => ResponseIncidentStatus::class,
        ];
    }
}
