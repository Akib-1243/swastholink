<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Models;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Reservations\Enums\ReservationStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A place held for a short time while the patient pays.
 *
 * @property string $id
 * @property string $availability_id
 * @property string|null $booking_id
 * @property string $held_by
 * @property int $quantity
 * @property Carbon $expires_at
 * @property string $status
 * @property int $version
 */
final class Reservation extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['availability_id', 'booking_id', 'held_by', 'quantity', 'expires_at', 'status'];

    protected $table = 'reservations';

    protected $attributes = ['status' => 'held', 'quantity' => 1, 'version' => 1];

    protected $casts = [
        'expires_at' => 'immutable_datetime',
        'quantity' => 'integer',
        'version' => 'integer',
    ];

    /** The state the reservation is in, as an enum. */
    public function state(): ?ReservationStatus
    {
        return ReservationStatus::tryFrom((string) $this->status);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function holder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'held_by');
    }

    /**
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    /**
     * @return BelongsTo<OfferingAvailability, $this>
     */
    public function availability(): BelongsTo
    {
        return $this->belongsTo(OfferingAvailability::class, 'availability_id');
    }
}
