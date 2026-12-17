<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InpatientManagement\Models;

use App\Modules\HealthcareOperations\InpatientManagement\Enums\InpatientStayStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient's stay in a hospital.
 *
 * The stay belongs to a workspace, so only the people who work in that
 * workspace may act on it.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $facility_id
 * @property string $admission_number
 * @property string|null $encounter_id
 * @property string|null $attending_professional_id
 * @property \Illuminate\Support\Carbon $admitted_at
 * @property \Illuminate\Support\Carbon|null $expected_discharge_on
 * @property \Illuminate\Support\Carbon|null $discharged_at
 * @property string|null $discharge_type
 * @property InpatientStayStatus $status
 * @property int $version
 */
final class InpatientStay extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = [
        'patient_id', 'workspace_id', 'facility_id', 'admission_number', 'encounter_id',
        'attending_professional_id', 'admitted_at', 'expected_discharge_on',
        'discharged_at', 'discharge_type', 'status',
    ];

    protected $attributes = ['status' => 'admitted', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'admitted_at' => 'immutable_datetime',
            'discharged_at' => 'immutable_datetime',
            'expected_discharge_on' => 'immutable_date',
            'status' => InpatientStayStatus::class,
        ];
    }
}
