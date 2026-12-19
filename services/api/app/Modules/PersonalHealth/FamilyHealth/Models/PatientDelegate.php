<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Models;

use App\Modules\HealthcareNetwork\PatientRelationships\Enums\RelationshipStatus;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A person who may act for a patient: a child, a guardian, a caregiver.
 *
 * An accepted relationship records that the invitee agreed to it. It grants no
 * access, no authority and no consent. Clinical record access and consent stay
 * with `Privacy/ConsentManagement`, which never reads this table.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $family_member_id
 * @property string|null $delegate_user_id
 * @property string $relationship_type
 * @property Carbon $valid_from
 * @property Carbon|null $valid_until
 * @property Carbon|null $revoked_at
 * @property int $version
 * @property string|null $status
 * @property Carbon|null $invitation_sent_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $accepted_at
 * @property Carbon|null $declined_at
 * @property string|null $decided_by_user_id
 */
final class PatientDelegate extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['patient_id', 'family_member_id', 'delegate_user_id', 'relationship_type',
        'valid_from', 'valid_until', 'revoked_at', 'status', 'invitation_sent_at', 'expires_at',
        'accepted_at', 'declined_at', 'decided_by_user_id'];

    protected $table = 'patient_delegates';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'valid_from' => 'immutable_datetime',
        'valid_until' => 'immutable_datetime',
        'revoked_at' => 'immutable_datetime',
        'version' => 'integer',
        'invitation_sent_at' => 'immutable_datetime',
        'expires_at' => 'immutable_datetime',
        'accepted_at' => 'immutable_datetime',
        'declined_at' => 'immutable_datetime',
    ];

    /**
     * Where the relationship stands.
     *
     * A null status means the row predates the invitation lifecycle, so it was
     * never sent to anybody and was never answered.
     */
    public function relationshipStatus(): RelationshipStatus
    {
        if ($this->status === null) {
            return RelationshipStatus::Legacy;
        }

        $status = RelationshipStatus::tryFrom($this->status) ?? RelationshipStatus::Legacy;

        // A pending invitation whose deadline has passed reads as expired, so
        // the answer is refused without a nightly job having to close it first.
        if ($status === RelationshipStatus::Pending && $this->expires_at !== null && $this->expires_at->isPast()) {
            return RelationshipStatus::Expired;
        }

        return $status;
    }

    /** Whether this row is an invitation that can still be answered. */
    public function isAnswerableInvitation(): bool
    {
        return $this->invitation_sent_at !== null
            && $this->status !== null
            && $this->relationshipStatus()->isAnswerable();
    }

    /**
     * @return BelongsTo<FamilyMember, $this>
     */
    public function familyMember(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'family_member_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function delegateUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delegate_user_id');
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
