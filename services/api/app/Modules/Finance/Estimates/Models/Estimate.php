<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Models;

use App\Modules\Finance\Estimates\Enums\EstimateStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A estimates moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property EstimateStatus $status
 * @property int $version
 *
 * @method static Builder<Estimate> open()
 */
final class Estimate extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'estimates';

    protected $fillable = [
        'workspace_id', 'status', 'version',


    ];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => EstimateStatus::class];
    }

    /**
     * @param  Builder<Estimate>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', EstimateStatus::OPEN);
    }
}
