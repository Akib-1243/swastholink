<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Models;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A window in which a provider offers a service.
 *
 * @property string $id
 * @property string $service_offering_id
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property int $capacity
 * @property int $booked_count
 * @property string $status
 * @property int $version
 */
final class OfferingAvailability extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['service_offering_id', 'starts_at', 'ends_at', 'capacity', 'booked_count', 'status'];

    protected $table = 'offering_availability';

    protected $attributes = ['status' => 'open', 'capacity' => 1, 'booked_count' => 0, 'version' => 1];

    protected $casts = [
        'starts_at' => 'immutable_datetime',
        'ends_at' => 'immutable_datetime',
        'capacity' => 'integer',
        'booked_count' => 'integer',
        'version' => 'integer',
    ];

    /**
     * @return BelongsTo<ServiceOffering, $this>
     */
    public function serviceOffering(): BelongsTo
    {
        return $this->belongsTo(ServiceOffering::class, 'service_offering_id');
    }

    /** Whether the slot still has room. */
    public function hasRoom(): bool
    {
        return $this->status === 'open' && $this->booked_count < $this->capacity;
    }
}
