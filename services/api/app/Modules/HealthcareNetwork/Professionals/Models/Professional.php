<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Models;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Specialties\Models\ProfessionalSpecialty;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $user_id
 * @property string $profession_code
 * @property string $public_name
 * @property string $slug
 * @property string $publication_status
 * @property int $version
 * @property bool|null $verified Loaded by VerifiedProfessionalQuery.
 */
class Professional extends Model
{
    use HasUuids, HasVersion;

    public const array PROFESSIONS = ['physician', 'nurse', 'pharmacist', 'dentist', 'lab_specialist', 'allied_health'];

    protected $fillable = ['user_id', 'profession_code', 'public_name', 'slug', 'publication_status', 'bio', 'qualifications_summary', 'practice_since_year', 'public_gender', 'photo_media_id', 'registration_public', 'language_codes'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'practice_since_year' => 'integer',
            'registration_public' => 'boolean',
            'language_codes' => 'array',
        ];
    }

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<ProfessionalCredential, $this>
     */
    public function credentials(): HasMany
    {
        return $this->hasMany(ProfessionalCredential::class, 'professional_id');
    }

    /**
     * @return BelongsToMany<Specialty, $this, ProfessionalSpecialty>
     */
    public function specialties(): BelongsToMany
    {
        return $this->belongsToMany(Specialty::class, 'professional_specialties', 'professional_id', 'specialty_id')
            ->using(ProfessionalSpecialty::class)->where('specialties.status', 'active')->orderBy('name');
    }
}
