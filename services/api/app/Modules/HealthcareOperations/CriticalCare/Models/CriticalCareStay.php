<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Models;

use App\Modules\HealthcareOperations\CriticalCare\Enums\CriticalCareStayStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A patient's time in critical care.
 *
 * The stay belongs to the inpatient stay it belongs to, and through it to the
 * workspace where the patient is.
 *
 * @property string $id
 * @property string $stay_id
 * @property string $ward_id
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property bool $ventilated
 * @property CriticalCareStayStatus $status
 * @property int $version
 */
final class CriticalCareStay extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['stay_id', 'ward_id', 'started_at', 'ended_at', 'ventilated', 'status'];

    protected $attributes = ['status' => 'active', 'ventilated' => false, 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'immutable_datetime',
            'ended_at' => 'immutable_datetime',
            'ventilated' => 'boolean',
            'status' => CriticalCareStayStatus::class,
        ];
    }
}
