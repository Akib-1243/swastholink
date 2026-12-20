<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One step in the life of a specimen (gap G-18). Rows are never changed.
 *
 * @property string $id
 * @property string $specimen_id
 * @property string|null $actor_id
 * @property string $event_type
 * @property string|null $from_status
 * @property string|null $to_status
 * @property string|null $note
 * @property int $sequence
 * @property Carbon $occurred_at
 */
final class SpecimenEvent extends Model
{
    use HasUuids;

    public const string CREATED = 'created';

    public const string COLLECTED = 'collected';

    public const string RECEIVED = 'received';

    public const string REJECTED = 'rejected';

    public const string DISCARDED = 'discarded';

    public const array EVENT_TYPES = [self::CREATED, self::COLLECTED, self::RECEIVED, self::REJECTED, self::DISCARDED];

    public $timestamps = false;

    protected $table = 'specimen_events';

    protected $fillable = ['specimen_id', 'actor_id', 'event_type', 'from_status', 'to_status', 'note', 'sequence', 'occurred_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['occurred_at' => 'datetime', 'sequence' => 'integer'];
    }
}
