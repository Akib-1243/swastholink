<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A window where a plan departs from its weekly rules: a day off, or extra hours.
 *
 * Unlike a rule, an exception is an event rather than a repeating pattern, so it
 * carries no version: it is added or removed, never edited in place.
 *
 * @property string $id
 * @property string $schedule_id
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property string $exception_type
 * @property string|null $reason_code
 * @property string $created_by
 */
final class ScheduleException extends Model
{
    use HasUuids;

    protected $fillable = ['schedule_id', 'starts_at', 'ends_at', 'exception_type', 'reason_code', 'created_by'];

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
}
