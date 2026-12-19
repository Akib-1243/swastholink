<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDecisionSupport\Models;

use App\Modules\Clinical\ClinicalDecisionSupport\Enums\ClinicalDecisionReviewStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasSteps;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A clinician's review of a decision-support recommendation attached to a patient record.
 *
 * @property string $id
 * @property string $record_id
 * @property string|null $ai_request_id
 * @property string|null $rule_key
 * @property string $recommendation
 * @property ClinicalDecisionReviewStatus $status
 * @property string|null $reviewer_id
 * @property CarbonImmutable|null $reviewed_at
 * @property string|null $decision_reason
 * @property int $version
 * @property-read PatientRecord $record
 * @property-read User|null $reviewer
 */
final class ClinicalDecisionReview extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'clinical_decision_reviews';

    protected $fillable = [
        'record_id',
        'ai_request_id',
        'rule_key',
        'recommendation',
        'status',
        'reviewer_id',
        'reviewed_at',
        'decision_reason',
    ];

    protected $attributes = [
        'status' => 'open',
        'version' => 1,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ClinicalDecisionReviewStatus::class,
            'reviewed_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<PatientRecord, $this>
     */
    public function record(): BelongsTo
    {
        return $this->belongsTo(PatientRecord::class, 'record_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
