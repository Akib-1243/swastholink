<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Models;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $professional_id
 * @property string $issuer
 * @property string $credential_type
 * @property string $identifier
 * @property string $status
 */
class ProfessionalCredential extends Model
{
    use HasUuids;

    protected $fillable = ['professional_id', 'issuer', 'credential_type', 'identifier', 'status'];

    /**
     * @return BelongsTo<Professional, $this>
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class, 'professional_id');
    }
}
