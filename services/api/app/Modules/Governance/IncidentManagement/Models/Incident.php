<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Models;

use App\Modules\Governance\IncidentManagement\Enums\IncidentStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Something that went wrong, and what was done about it.
 *
 * The details are encrypted before they are stored, because an incident may
 * name a patient.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $incident_number
 * @property string $category
 * @property string $severity
 * @property string $title
 * @property string $details_encrypted Encrypted before it is stored.
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property \Illuminate\Support\Carbon $detected_at
 * @property string $reported_by
 * @property string|null $owner_id
 * @property \Illuminate\Support\Carbon|null $authority_notified_at
 * @property \Illuminate\Support\Carbon|null $people_notified_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property IncidentStatus $status
 * @property int $version
 */
final class Incident extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'incident_number', 'category', 'severity', 'title',
        'details_encrypted', 'occurred_at', 'detected_at', 'reported_by', 'owner_id',
        'authority_notified_at', 'people_notified_at', 'closed_at', 'status'];

    protected $hidden = ['details_encrypted'];

    protected $table = 'incidents';

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'details_encrypted' => 'encrypted',
            'occurred_at' => 'immutable_datetime',
            'detected_at' => 'immutable_datetime',
            'authority_notified_at' => 'immutable_datetime',
            'people_notified_at' => 'immutable_datetime',
            'closed_at' => 'immutable_datetime',
            'status' => IncidentStatus::class,
        ];
    }
}
