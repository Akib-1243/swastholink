<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One step in the life of a consent. Rows are never changed.
 *
 * @property string $id
 * @property string $consent_id
 * @property string $actor_user_id
 * @property string $event_type
 * @property Carbon $occurred_at
 */
final class ConsentEvent extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['actor_user_id', 'event_type', 'occurred_at', 'reason_code'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }
}
