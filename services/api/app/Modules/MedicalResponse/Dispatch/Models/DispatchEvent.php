<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `dispatch_events`.
 *
 * @property string $id
 * @property string $request_id
 * @property string|null $response_id
 * @property string $dispatcher_id
 * @property string $event_type
 * @property string|null $note
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class DispatchEvent extends Model
{
    use HasUuids;

    protected $table = 'dispatch_events';

    protected $fillable = [
        'request_id',
        'response_id',
        'dispatcher_id',
        'event_type',
        'note',
        'occurred_at',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }
}
