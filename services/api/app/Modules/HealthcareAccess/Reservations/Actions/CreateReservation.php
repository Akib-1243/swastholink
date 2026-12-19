<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reservations\Actions;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use App\Modules\Platform\Identity\Models\User;

/**
 * Holds places for a few minutes, so two people cannot book the last one.
 *
 * The window is locked while the places are counted: what is booked, plus what
 * other people hold and has not run out, plus this hold, must fit. A person
 * holds a window once at a time. Call inside a transaction.
 */
final class CreateReservation
{
    public const int HOLD_MINUTES = 15;

    public function handle(User $actor, string $availabilityId, int $quantity): Reservation
    {
        $window = OfferingAvailability::query()->whereKey($availabilityId)->lockForUpdate()->firstOrFail();
        abort_unless($window->status === 'open' && $window->starts_at->isFuture(), 409, 'This time can no longer be booked.');
        abort_unless($window->serviceOffering()->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('publication_status')->orWhere('publication_status', 'published'))->exists(), 409, 'This service is not offered now.');
        $open = Reservation::query()->where('availability_id', $window->id)->where('status', 'held')->where('expires_at', '>', now());
        abort_if((clone $open)->where('held_by', $actor->id)->exists(), 409, 'You already hold a place here.');
        abort_if($window->booked_count + (int) $open->sum('quantity') + $quantity > $window->capacity, 409, 'There is not enough room left.');

        return Reservation::query()->create([
            'availability_id' => $window->id,
            'held_by' => $actor->id,
            'quantity' => $quantity,
            'expires_at' => now()->addMinutes(self::HOLD_MINUTES),
            'status' => 'held',
        ])->refresh();
    }
}
