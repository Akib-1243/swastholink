<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Models;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $professional_id
 * @property string $issuer
 * @property string $credential_type
 * @property string $identifier
 * @property string $status
 * @property Carbon|null $expires_on
 */
class ProfessionalCredential extends Model
{
    use HasUuids;

    public const array TYPES = ['medical_license', 'nursing_license', 'pharmacy_license', 'specialty_board'];

    protected $fillable = ['professional_id', 'issuer', 'credential_type', 'identifier', 'status', 'expires_on', 'document_id', 'issuing_country', 'issued_on'];

    protected $attributes = ['status' => 'unverified'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['expires_on' => 'date', 'issued_on' => 'date'];
    }

    /**
     * Verified by a reviewer and not expired.
     *
     * @param  Builder<ProfessionalCredential>  $query
     */
    public function scopeValid(Builder $query): void
    {
        $query->where('professional_credentials.status', CredentialStatus::Verified->value)
            ->where(fn ($q) => $q->whereNull('expires_on')->orWhereDate('expires_on', '>=', today()->toDateString()));
    }

    public function isExpired(): bool
    {
        return $this->expires_on?->lt(today()) ?? false;
    }

    /**
     * @return BelongsTo<Professional, $this>
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class, 'professional_id');
    }
}
