<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Models;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A degree a professional holds, such as MBBS or FCPS, shown on the public profile.
 *
 * The evidence document stays private to the professional and the reviewers. Only
 * a verified qualification is meant for the public profile.
 *
 * @property string $id
 * @property string $professional_id
 * @property string $degree_code
 * @property string $degree_name
 * @property string|null $field
 * @property string $institution
 * @property string $country
 * @property int|null $completed_year
 * @property string|null $evidence_document_id
 * @property string $verification_status
 * @property int $position
 * @property int $version
 */
final class Qualification extends Model
{
    use HasUuids, HasVersion;

    public const array STATUSES = ['unverified', 'verified', 'rejected'];

    protected $table = 'professional_qualifications';

    protected $fillable = [
        'professional_id', 'degree_code', 'degree_name', 'field', 'institution', 'country',
        'completed_year', 'evidence_document_id', 'verification_status', 'position',
    ];

    protected $attributes = ['verification_status' => 'unverified', 'position' => 0, 'version' => 1];

    /**
     * @return BelongsTo<Professional, $this>
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    /**
     * Only qualifications a reviewer has checked, in display order.
     *
     * @param  Builder<Qualification>  $query
     * @return Builder<Qualification>
     */
    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', 'verified')->orderBy('position');
    }
}
