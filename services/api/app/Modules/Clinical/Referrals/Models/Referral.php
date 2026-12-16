<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\Referrals\Enums\ReferralStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Support\Carbon;

/**
 * Sends the patient to another provider. It gives no access to records: the recipient sees it,
 * and anything else, only when the patient consents.
 *
 * @property string|null $encounter_id
 * @property string $referring_professional_id
 * @property string|null $recipient_workspace_id
 * @property string|null $recipient_professional_id
 * @property string|null $recipient_name
 * @property string|null $specialty_id
 * @property string $urgency
 * @property string $reason
 * @property ReferralStatus $status
 * @property Carbon|null $answered_at
 * @property string|null $appointment_id
 * @property int $version
 */
final class Referral extends ClinicalEntry
{
    use HasVersion;

    public const array URGENCIES = ['routine', 'urgent', 'emergency'];

    protected $table = 'referrals';

    protected $fillable = ['encounter_id', 'referring_professional_id', 'recipient_workspace_id', 'recipient_professional_id',
        'recipient_name', 'specialty_id', 'urgency', 'reason', 'status', 'answered_at', 'appointment_id'];

    protected $attributes = ['status' => 'sent', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['reason' => 'encrypted', 'status' => ReferralStatus::class, 'answered_at' => 'datetime'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Referral;
    }

    /** A recipient without an account here, who cannot answer. */
    public function isOutside(): bool
    {
        return $this->recipient_workspace_id === null && $this->recipient_professional_id === null;
    }
}
