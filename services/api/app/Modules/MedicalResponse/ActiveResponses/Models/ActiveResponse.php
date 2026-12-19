<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Models;

use App\Modules\MedicalResponse\ActiveResponses\Enums\ActiveResponseStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A active responses moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property Carbon|null $on_scene_at
 * @property Carbon|null $ended_at
 * @property Carbon|null $ended_at
 * @property ActiveResponseStatus $status
 * @property int $version
 *
 * @method static Builder<ActiveResponse> open()
 */
final class ActiveResponse extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'active_responses';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'on_scene_at',
        'ended_at',

    ];

    protected $attributes = ['status' => 'accepted', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ActiveResponseStatus::class];
    }

    /**
     * @param  Builder<ActiveResponse>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', ActiveResponseStatus::OPEN);
    }
}
