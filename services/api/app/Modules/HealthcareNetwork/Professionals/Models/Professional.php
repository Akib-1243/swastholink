<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Models;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property int $user_id
 * @property string $profession_code
 * @property string $public_name
 * @property string $publication_status
 */
class Professional extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'profession_code', 'public_name', 'publication_status'];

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
}
