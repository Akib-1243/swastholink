<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Models;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\CareDelivery\Telehealth\Enums\TelehealthSessionStatus;
use App\Shared\Concerns\HasSteps;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A telehealth session tied to a consultation. No recording is allowed in v1.0.
 *
 * @property string $id
 * @property string $consultation_id
 * @property string $provider_key
 * @property string $provider_session_ref_encrypted
 * @property TelehealthSessionStatus $status
 * @property CarbonImmutable|null $starts_at
 * @property CarbonImmutable|null $ends_at
 * @property bool $recording_allowed
 * @property int $version
 * @property-read Consultation $consultation
 */
final class TelehealthSession extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'telehealth_sessions';

    protected $fillable = [
        'consultation_id',
        'provider_key',
        'provider_session_ref_encrypted',
        'status',
        'starts_at',
        'ends_at',
        'recording_allowed',
    ];

    protected $attributes = [
        'status' => 'scheduled',
        'recording_allowed' => false,
        'version' => 1,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TelehealthSessionStatus::class,
            'provider_session_ref_encrypted' => 'encrypted',
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'recording_allowed' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Consultation, $this>
     */
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }
}
