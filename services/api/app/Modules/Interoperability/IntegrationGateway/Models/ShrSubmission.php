<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Interoperability\IntegrationGateway\Enums\ShrSubmissionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One request to send a patient's records to the Shared Health Record (gap G-20). The bundle is never stored.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $patient_id
 * @property string|null $requested_by
 * @property ShrSubmissionStatus $status
 * @property string|null $bundle_digest
 * @property int $resource_count
 * @property int $attempts
 * @property int|null $response_code
 * @property string|null $error_code
 * @property string|null $error_detail
 * @property Carbon|null $submitted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Patient|null $patient
 */
final class ShrSubmission extends Model
{
    use HasUuids;

    protected $table = 'shr_submissions';

    protected $fillable = [
        'workspace_id', 'patient_id', 'requested_by', 'status', 'bundle_digest', 'resource_count',
        'attempts', 'response_code', 'error_code', 'error_detail', 'submitted_at',
    ];

    protected $attributes = ['status' => 'pending', 'attempts' => 0, 'resource_count' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ShrSubmissionStatus::class,
            'resource_count' => 'integer',
            'attempts' => 'integer',
            'response_code' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
