<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Actions;

use App\Modules\HealthcareAccess\Reservations\Enums\ReservationStatus;
use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use App\Modules\HealthcareAccess\Reservations\Policies\ReservationPolicy;
use App\Modules\HealthcareAccess\Reservations\Requests\ChangeReservationStatusRequest;
use App\Modules\Platform\Identity\Models\User;

/**
 * Use or release a reservation.
 *
 * A reservation holds a place for a few minutes. It may be used once a booking
 * has taken the place, and it may be released while it is still held. A hold
 * that has run out is expired, and an expired hold is not used or released but
 * simply ends.
 *
 * Call inside a transaction.
 */
final class ChangeReservationStatus
{
    public function __construct(private ReservationPolicy $policy) {}

    /**
     * @param  ReservationStatus::Used|ReservationStatus::Released  $status
     */
    public function handle(ChangeReservationStatusRequest $request, Reservation $reservation, ReservationStatus $status): Reservation
    {
        /** @var User $actor */
        $actor = $request->user();

        abort_unless($this->policy->change($actor, $reservation), 403, 'You may not change this reservation.');

        // Using a place is the provider's act; releasing it may be the holder's.
        if ($status === ReservationStatus::Used) {
            abort_unless($this->policy->serve($actor, $reservation), 403, 'Only the provider may use this reservation.');
        }

        abort_unless($reservation->state()?->isOpen() === true, 409, 'This reservation has already ended.');

        // A hold that has run out cannot be used.
        abort_if($status === ReservationStatus::Used && $reservation->expires_at->isPast(), 409, 'This reservation has expired.');

        $reservation->changeAtVersion($request->integer('version'), ['status' => $status->value]);

        return $reservation;
    }
}
