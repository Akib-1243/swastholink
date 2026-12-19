<?php

declare(strict_types=1);

namespace App\Modules\Finance\Settlements\Models;

use App\Modules\Finance\Settlements\Enums\SettlementStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A settlements moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property Carbon|null $settled_at
 * @property SettlementStatus $status
 * @property int $version
 *
 * @method static Builder<Settlement> open()
 */
final class Settlement extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'settlements';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'settled_at',

    ];

    protected $attributes = ['status' => 'expected', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => SettlementStatus::class];
    }

    /**
     * @param  Builder<Settlement>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', SettlementStatus::OPEN);
    }
}
