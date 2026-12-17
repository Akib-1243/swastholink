<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A person who may act for a patient: a child, a guardian, a caregiver.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $family_member_id
 * @property string|null $delegate_user_id
 * @property string $relationship_type
 * @property \Illuminate\Support\Carbon $valid_from
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property \Illuminate\Support\Carbon|null $revoked_at
 * @property int $version
 */
final class PatientDelegate extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'family_member_id', 'delegate_user_id', 'relationship_type',
        'valid_from', 'valid_until', 'revoked_at'];

    protected $table = 'patient_delegates';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'valid_from' => 'immutable_datetime',
        'valid_until' => 'immutable_datetime',
        'revoked_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function familyMember(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'family_member_id');
    }

    public function delegateUser(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Platform\Identity\Models\User::class, 'delegate_user_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }
}
