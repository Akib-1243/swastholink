<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Models;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ProfessionalScopeStatus;
use App\Modules\HealthcareNetwork\ProfessionalScopes\Enums\ScopeCode;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * What a professional may do, in one specialty or in general.
 *
 * @property string $id
 * @property string $professional_id
 * @property string|null $specialty_id
 * @property ScopeCode $scope_code
 * @property ProfessionalScopeStatus $status
 * @property string|null $approved_by
 * @property Carbon|null $valid_until
 * @property int $version
 * @property Carbon|null $created_at
 */
final class ProfessionalScope extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['professional_id', 'specialty_id', 'scope_code', 'status', 'approved_by', 'valid_until'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['scope_code' => ScopeCode::class, 'status' => ProfessionalScopeStatus::class, 'valid_until' => 'datetime'];
    }

    /** Checked on every read, so expiry never waits for a job. */
    public function currentStatus(): ProfessionalScopeStatus
    {
        return $this->status === ProfessionalScopeStatus::Approved && $this->valid_until?->isFuture() === false
            ? ProfessionalScopeStatus::Expired : $this->status;
    }

    /**
     * @return BelongsTo<Professional, $this>
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class, 'professional_id');
    }

    /**
     * @return BelongsTo<Specialty, $this>
     */
    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class, 'specialty_id');
    }
}
