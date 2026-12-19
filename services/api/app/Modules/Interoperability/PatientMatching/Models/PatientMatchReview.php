<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Models;

use App\Modules\Interoperability\PatientMatching\Enums\PatientMatchReviewStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `patient_match_reviews`.
 *
 * @property string $id
 * @property string|null $external_system_id
 * @property string|null $external_key_encrypted
 * @property string|null $first_patient_id
 * @property string|null $candidate_patient_id
 * @property array<string, mixed> $match_reasons
 * @property string|null $reviewer_id
 * @property \Illuminate\Support\Carbon|null $reviewed_at
 * @property PatientMatchReviewStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class PatientMatchReview extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'patient_match_reviews';

    protected $fillable = [
        'external_system_id',
        'external_key_encrypted',
        'first_patient_id',
        'candidate_patient_id',
        'match_reasons',
        'reviewer_id',
        'reviewed_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'external_key_encrypted' => 'encrypted',
            'match_reasons' => 'array',
            'reviewed_at' => 'datetime',
            'version' => 'integer',
            'status' => PatientMatchReviewStatus::class,
        ];
    }
}
