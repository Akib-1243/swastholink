<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Models;

use App\Modules\PersonalHealth\FamilyHealth\Enums\FamilyRelationship;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $patient_id
 * @property string $display_name
 * @property FamilyRelationship $relationship_type
 * @property string|null $phone
 * @property string|null $email
 * @property bool $is_emergency_contact
 * @property bool $is_emergency_primary
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $revoked_at
 * @property int $version
 */
final class FamilyMember extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'display_name', 'relationship_type', 'phone', 'email',
        'is_emergency_contact', 'is_emergency_primary', 'notes', 'revoked_at'];

    protected $table = 'family_members';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'relationship_type' => FamilyRelationship::class,
        'is_emergency_contact' => 'boolean',
        'is_emergency_primary' => 'boolean',
        'revoked_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }
}
