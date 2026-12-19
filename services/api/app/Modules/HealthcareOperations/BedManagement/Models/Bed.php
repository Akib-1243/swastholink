<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Models;

use App\Modules\HealthcareOperations\BedManagement\Enums\BedStatus;
use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A bed a patient may lie in.
 *
 * A bed is not stored as occupied. That comes from an open bed assignment, so
 * the two can never disagree.
 *
 * @property string $id
 * @property string $ward_id
 * @property string $code
 * @property BedStatus $status
 * @property int $version
 */
final class Bed extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['ward_id', 'code', 'bed_type', 'label', 'status'];

    protected $attributes = ['status' => 'available', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => BedStatus::class];
    }

    /**
     * @return BelongsTo<Ward, $this>
     */
    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class, 'ward_id');
    }
}
