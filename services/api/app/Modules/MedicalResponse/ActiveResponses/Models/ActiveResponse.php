<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Models;

use App\Modules\MedicalResponse\ActiveResponses\Enums\ActiveResponseStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `active_responses`.
 *
 * @property string $id
 * @property string $request_id
 * @property string $workspace_id
 * @property string $accepted_by
 * @property \Illuminate\Support\Carbon $accepted_at
 * @property \Illuminate\Support\Carbon|null $on_scene_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property ActiveResponseStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ActiveResponse extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'active_responses';

    protected $fillable = [
        'request_id',
        'workspace_id',
        'accepted_by',
        'accepted_at',
        'on_scene_at',
        'ended_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'accepted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'on_scene_at' => 'datetime',
            'ended_at' => 'datetime',
            'version' => 'integer',
            'status' => ActiveResponseStatus::class,
        ];
    }
}
