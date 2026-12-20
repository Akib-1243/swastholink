<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Models;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Specialties\Models\ProfessionalSpecialty;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * @property string $id
 * @property string $user_id
 * @property string $profession_code
 * @property string $public_name
 * @property string $slug
 * @property string $publication_status
 * @property int $version
 * @property list<string> $language_codes
 * @property string|null $bio
 * @property string|null $qualifications_summary
 * @property int|null $practice_since_year
 * @property string|null $public_gender
 * @property bool|null $registration_public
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
        ];
    }

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * Language codes such as "bn" and "en". Postgres keeps them in a varchar array
     * and SQLite in text, so both forms are read and the right one is written.
     *
     * @return Attribute<list<string>, list<string>|null>
     */
    protected function languageCodes(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $raw): array => self::parseLanguageCodes($raw),
            set: function (?array $codes): ?string {
                $codes = array_values(array_unique($codes ?? []));
                if ($codes === []) {
                    return null;
                }

                return DB::getDriverName() === 'pgsql' ? '{'.implode(',', $codes).'}' : json_encode($codes, JSON_THROW_ON_ERROR);
            },
        );
    }

    /**
     * @return list<string>
     */
    public static function parseLanguageCodes(mixed $raw): array
    {
        if (! is_string($raw) || $raw === '') {
            return [];
        }
        $codes = str_starts_with($raw, '[') ? json_decode($raw, true) : explode(',', trim($raw, '{}'));

        return array_values(array_filter(array_map(fn (mixed $code): string => trim((string) $code, ' "'), is_array($codes) ? $codes : []),
            fn (string $code): bool => preg_match('/\A[a-z]{2,3}\z/', $code) === 1));
    }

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
