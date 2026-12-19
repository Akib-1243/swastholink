<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Models;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string|null $subject_user_id
 * @property string|null $organization_id
 * @property string|null $professional_credential_id
 * @property string $requested_by
 * @property string|null $reviewer_id
 * @property string $status
 * @property Carbon|null $decision_at
 * @property string|null $reason_code
 * @property int $version
 */
class VerificationRequest extends Model
{
    use HasUuids;

    /** Everything a reviewer or applicant needs to see about the subject. */
    public const SUBJECT = ['subjectUser.professional', 'professionalCredential', 'organization.healthcareOrganization'];

    protected $fillable = [
        'subject_user_id',
        'organization_id',
        'professional_credential_id',
        'requested_by',
        'reviewer_id',
        'status',
        'decision_at',
        'reason_code',
        'version',
        'patient_relationship_id',
        'subject_kind',
        'professional_id',
        'facility_id',
        'expires_on',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'decision_at' => 'datetime',
            'version' => 'integer',
            'expires_on' => 'date',
            'reviewer_note_encrypted' => 'encrypted',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function subjectUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subject_user_id');
    }

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    /**
     * @return BelongsTo<ProfessionalCredential, $this>
     */
    public function professionalCredential(): BelongsTo
    {
        return $this->belongsTo(ProfessionalCredential::class, 'professional_credential_id');
    }
}
