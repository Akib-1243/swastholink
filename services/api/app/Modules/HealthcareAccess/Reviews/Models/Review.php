<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Models;

use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Reviews\Enums\ModerationStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A patient's account of a visit or a booking.
 *
 * @property string $id
 * @property string|null $appointment_id
 * @property string|null $booking_id
 * @property string $author_id
 * @property int $rating
 * @property string|null $body
 * @property string $moderation_status
 * @property string|null $moderated_by
 * @property string|null $provider_reply
 * @property int $version
 */
final class Review extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['appointment_id', 'booking_id', 'author_id', 'rating', 'body',
        'moderation_status', 'moderated_by', 'provider_reply', 'provider_replied_at', 'display_anonymous',
        'professional_id', 'facility_id', 'service_offering_id'];

    protected $table = 'reviews';

    protected $attributes = ['moderation_status' => 'pending', 'version' => 1];

    protected $casts = [
        'rating' => 'integer',
        'provider_replied_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    /** The moderation state, as an enum. */
    public function state(): ?ModerationStatus
    {
        return ModerationStatus::tryFrom((string) $this->moderation_status);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    /**
     * @return HasMany<ReviewReport, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(ReviewReport::class, 'review_id');
    }
}
