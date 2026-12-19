<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyAlertSeverity;
use App\Modules\MedicationManagement\MedicationSafety\Enums\SafetyReviewStatus;
use App\Modules\MedicationManagement\Prescriptions\Models\Prescription;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A worry about a prescription that the prescriber has to answer. A person raises it; nothing is checked by itself.
 *
 * @property string $prescription_id
 * @property string|null $prescription_item_id
 * @property string $alert_code
 * @property SafetyAlertSeverity $severity
 * @property SafetyReviewStatus $status
 * @property string|null $reviewer_id
 * @property Carbon|null $reviewed_at
 * @property string|null $override_reason
 * @property-read Prescription $prescription
 * @property-read User|null $reviewer
 */
final class MedicationSafetyReview extends CareRecord
{
    protected $fillable = ['prescription_id', 'prescription_item_id', 'alert_code', 'severity', 'status', 'reviewer_id', 'reviewed_at', 'override_reason'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['severity' => SafetyAlertSeverity::class, 'status' => SafetyReviewStatus::class, 'reviewed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Prescription, $this>
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function patientId(): string
    {
        return $this->prescription->patientRecord()->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->prescription->patientRecord()->workspace_id;
    }
}
