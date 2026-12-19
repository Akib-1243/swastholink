<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Scheduling\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One repeating window in a professional's normal week, such as Sunday 17:00 to 21:00.
 *
 * @property string $id
 * @property string $schedule_id
 * @property int $weekday 0 is Sunday, matching Carbon's day of week.
 * @property string $starts_at
 * @property string $ends_at
 * @property int $capacity
 * @property string $valid_from
 * @property string|null $valid_until
 * @property int $version
 */
final class ScheduleRule extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['schedule_id', 'weekday', 'starts_at', 'ends_at', 'capacity', 'valid_from', 'valid_until'];

    protected $attributes = ['capacity' => 1, 'version' => 1];

    /**
     * @return BelongsTo<Schedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }
}
