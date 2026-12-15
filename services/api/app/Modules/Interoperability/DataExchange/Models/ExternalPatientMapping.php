<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Which patient a number of another system means. People decide this; it is never guessed from a name.
 *
 * @property string $id
 * @property string $external_system_id
 * @property string $external_patient_key
 * @property string $patient_id
 * @property string $status
 */
final class ExternalPatientMapping extends Model
{
    use HasUuids;

    public const string VERIFIED = 'verified';

    public const string REVOKED = 'revoked';

    protected $fillable = ['external_patient_key', 'patient_id', 'status'];

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
