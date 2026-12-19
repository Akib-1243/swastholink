<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Models;

use App\Modules\CareDelivery\Scheduling\Enums\SlotStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One bookable time produced from a plan's rules and exceptions.
 *
 * `booked_count` is kept alongside `capacity` so a slot is claimed with a single
 * locked update rather than a count over the appointments table.
 *
 * @property string $id
 * @property string $schedule_id
 * @property string $workspace_id
 * @property string $professional_id
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property int $capacity
 * @property int $booked_count
 * @property string $status
 * @property int $version
 */
final class ScheduleSlot extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'schedule_slots';

    protected $fillable = [
        'schedule_id', 'workspace_id', 'professional_id', 'starts_at', 'ends_at',
        'capacity', 'booked_count', 'status',
    ];

    protected $attributes = ['capacity' => 1, 'booked_count' => 0, 'status' => 'open', 'version' => 1];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Schedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    /** Whether a patient could still take this slot. */
    public function hasRoom(): bool
    {
        return SlotStatus::from($this->status)->isBookable()
            && $this->booked_count < $this->capacity
            && $this->starts_at->isFuture();
    }
}
