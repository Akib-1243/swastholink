<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Models;

use App\Modules\HealthcareOperations\WardManagement\Enums\WardStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A ward a patient may be admitted to.
 *
 * The ward belongs to a facility, so a person may only read the wards of the
 * facilities they work in.
 *
 * @property string $id
 * @property string $facility_id
 * @property string|null $department_id
 * @property string $code
 * @property string $name
 * @property string $ward_type
 * @property string $gender_rule
 * @property WardStatus $status
 * @property int $version
 */
final class Ward extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['facility_id', 'department_id', 'code', 'name', 'ward_type', 'gender_rule', 'status'];

    protected $attributes = ['status' => 'active', 'gender_rule' => 'any', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => WardStatus::class];
    }

    /**
     * @return HasMany<Bed, $this>
     */
    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class, 'ward_id');
    }
}
