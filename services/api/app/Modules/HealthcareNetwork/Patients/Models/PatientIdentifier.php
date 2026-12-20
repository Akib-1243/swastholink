<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Models;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A government or local identifier held for a patient.
 *
 * The raw value is never stored in clear: `value_encrypted` is encrypted text
 * and `value_digest` is a SHA-256 digest used only for duplicate detection.
 * Database constraints in `2026_12_20_0001_create_designed_tables_wave_1.php`
 * enforce one live identifier per (patient, type, country) and one verified
 * holder per (type, country, digest).
 *
 * @property string $id
 * @property string $patient_id
 * @property string $identifier_type
 * @property string $issuing_country
 * @property string $value_encrypted
 * @property string $value_digest
 * @property string $value_last4
 * @property string $status
 * @property string $recorded_by
 * @property string|null $verified_by
 * @property Carbon|null $verified_at
 * @property string|null $verification_method
 * @property Carbon|null $retired_at
 * @property int $version
 */
final class PatientIdentifier extends Model
{
    use HasUuids;

    public const TYPE_UHID = 'uhid';

    public const TYPE_NATIONAL_ID = 'national_id';

    public const TYPE_BIRTH_REGISTRATION = 'birth_registration';

    public const TYPE_PASSPORT = 'passport';

    /** @var list<string> */
    public const TYPES = [self::TYPE_UHID, self::TYPE_NATIONAL_ID, self::TYPE_BIRTH_REGISTRATION, self::TYPE_PASSPORT];

    public const STATUS_UNVERIFIED = 'unverified';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_RETIRED = 'retired';

    public const METHOD_DOCUMENT_SEEN = 'document_seen';

    public const METHOD_DGHS = 'dghs';

    /** @var list<string> */
    public const METHODS = [self::METHOD_DOCUMENT_SEEN, self::METHOD_DGHS];

    protected $fillable = [
        'patient_id', 'identifier_type', 'issuing_country', 'value_encrypted',
        'value_digest', 'value_last4', 'status', 'recorded_by', 'verified_by',
        'verified_at', 'verification_method', 'retired_at', 'version',
    ];

    protected $hidden = ['value_encrypted', 'value_digest'];

    protected $attributes = ['issuing_country' => 'BD', 'status' => 'unverified', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'retired_at' => 'datetime',
            'version' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
