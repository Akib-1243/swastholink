<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Actions;

use App\Modules\HealthcareAccess\Bookings\Enums\BookingStatus;
use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Bookings\Policies\BookingPolicy;
use App\Modules\HealthcareAccess\Bookings\Requests\ChangeBookingStatusRequest;
use App\Modules\Platform\Identity\Models\User;

/**
 * Move a booking to its next state.
 *
 * The lifecycle is one way: a booking is requested, then confirmed, then
 * completed. It may be cancelled while it is still open, and a confirmed
 * booking may instead be marked as a no-show. A booking that has ended is
 * never reopened, because a visit that happened cannot be un-happened.
 *
 * Call inside a transaction.
 */
final class ChangeBookingStatus
{
    public function __construct(private BookingPolicy $policy) {}

    /**
     * @param  BookingStatus::Confirmed|BookingStatus::Completed|BookingStatus::Cancelled|BookingStatus::NoShow  $status
     */
    public function handle(ChangeBookingStatusRequest $request, Booking $booking, BookingStatus $status): Booking
    {
        /** @var User $actor */
        $actor = $request->user();

        abort_unless($this->policy->change($actor, $booking), 403, 'You may not change this booking.');

        // Only the patient may cancel; only the provider may answer for the visit.
        if ($status === BookingStatus::Cancelled) {
            abort_unless($this->policy->cancel($actor, $booking), 403, 'Only the patient may cancel this booking.');
        } else {
            abort_unless($this->policy->serve($actor, $booking), 403, 'Only the provider may change this booking.');
        }

        abort_unless($this->mayMove($booking->status, $status), 409, 'This booking cannot be moved to that state.');

        $booking->changeAtVersion($request->integer('version'), ['status' => $status->value]);

        return $booking;
    }

    /** Whether a booking in one state may move to another. */
    private function mayMove(string $from, BookingStatus $to): bool
    {
        $current = BookingStatus::tryFrom($from);
        if ($current === null) {
            return false;
        }

        return match ($to) {
            BookingStatus::Confirmed => in_array($current, [BookingStatus::Requested, BookingStatus::LegacyPending], true),
            BookingStatus::Completed => $current === BookingStatus::Confirmed,
            BookingStatus::Cancelled => $current->isOpen(),
            BookingStatus::NoShow => $current === BookingStatus::Confirmed,
            default => false,
        };
    }
}
