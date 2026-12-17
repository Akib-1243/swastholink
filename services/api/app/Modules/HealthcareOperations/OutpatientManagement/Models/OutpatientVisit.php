<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Models;

use App\Modules\HealthcareOperations\OutpatientManagement\Enums\OutpatientVisitStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A visit a patient makes to an outpatient department.
 *
 * The visit belongs to the encounter it came from, so there is only ever one
 * visit per encounter.
 *
 * @property string $id
 * @property string $encounter_id
 * @property string $department_id
 * @property string|null $queue_ticket_id
 * @property string $disposition
 * @property OutpatientVisitStatus $status
 * @property int $version
 */
final class OutpatientVisit extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['encounter_id', 'department_id', 'queue_ticket_id', 'disposition', 'status'];

    protected $attributes = ['disposition' => 'unknown', 'status' => 'waiting', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => OutpatientVisitStatus::class];
    }
}
