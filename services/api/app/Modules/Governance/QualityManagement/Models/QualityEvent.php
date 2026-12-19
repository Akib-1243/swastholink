<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Models;

use App\Modules\Governance\QualityManagement\Enums\QualityEventStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Something that happened in a workspace and may need work done about it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $category
 * @property string $title
 * @property string|null $details
 * @property \Illuminate\Support\Carbon $occurred_at
 * @property string $reported_by
 * @property QualityEventStatus $status
 * @property int $version
 */
final class QualityEvent extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'category', 'title', 'details', 'occurred_at', 'reported_by', 'status'];

    protected $table = 'quality_events';

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'immutable_datetime',
            'status' => QualityEventStatus::class,
        ];
    }

    /**
     * @return HasMany<CorrectiveAction, $this>
     */
    public function actions(): HasMany
    {
        return $this->hasMany(CorrectiveAction::class, 'quality_event_id');
    }
}
