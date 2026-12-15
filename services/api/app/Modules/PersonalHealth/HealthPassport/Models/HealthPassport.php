<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthPassport\Models;

use App\Modules\PersonalHealth\HealthProfiles\Enums\HealthSection;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * The summary a patient chose to keep ready. It names records and their versions, not their content.
 *
 * @property string $id
 * @property string $patient_id
 * @property Collection<int, HealthSection> $sections
 * @property Carbon $generated_at
 */
final class HealthPassport extends Model
{
    use HasUuids;

    protected $fillable = ['patient_id', 'sections', 'generated_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['sections' => AsEnumCollection::of(HealthSection::class), 'generated_at' => 'datetime'];
    }

    /**
     * @return HasMany<HealthPassportRecord, $this>
     */
    public function records(): HasMany
    {
        return $this->hasMany(HealthPassportRecord::class, 'passport_id');
    }
}
