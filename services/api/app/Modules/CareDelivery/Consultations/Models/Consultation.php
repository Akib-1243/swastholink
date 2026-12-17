<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Models;

use App\Modules\CareDelivery\Consultations\Enums\ConsultationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $workspace_id
 * @property string $professional_id
 * @property string $patient_id
 * @property string|null $appointment_id
 * @property string $modality
 * @property ConsultationStatus $status
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property string|null $summary
 * @property int $version
 */
final class Consultation extends Model
{
    use HasUuids;

    protected $fillable = ['workspace_id', 'professional_id', 'patient_id', 'appointment_id',
        'modality', 'status', 'starts_at', 'ended_at', 'summary'];

    protected $attributes = ['status' => 'scheduled', 'version' => 1];

    protected $casts = [
        'status' => ConsultationStatus::class,
        'starts_at' => 'immutable_datetime',
        'ended_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function professional(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Professionals\Models\Professional::class, 'professional_id');
    }
}
