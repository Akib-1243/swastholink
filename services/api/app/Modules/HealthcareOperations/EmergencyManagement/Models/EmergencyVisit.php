<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Models;

use App\Modules\HealthcareOperations\EmergencyManagement\Enums\EmergencyVisitStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient's arrival at the emergency department.
 *
 * The visit belongs to the encounter it came from, and through the encounter
 * to the department that saw the patient.
 *
 * @property string $id
 * @property string $encounter_id
 * @property string $department_id
 * @property string $arrival_mode
 * @property string|null $triage_scale
 * @property int|null $triage_level
 * @property string|null $triaged_by
 * @property \Illuminate\Support\Carbon|null $triaged_at
 * @property string $disposition
 * @property EmergencyVisitStatus $status
 * @property int $version
 */
final class EmergencyVisit extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['encounter_id', 'department_id', 'arrival_mode', 'triage_scale', 'triage_level',
        'triaged_by', 'triaged_at', 'disposition', 'status'];

    protected $attributes = ['status' => 'waiting', 'disposition' => 'unknown', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'triaged_at' => 'immutable_datetime',
            'status' => EmergencyVisitStatus::class,
        ];
    }
}
