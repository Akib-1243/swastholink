<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Models;

use App\Modules\SupplyChain\Procurement\Enums\ProcurementCaseStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A procurement cases moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property ProcurementCaseStatus $status
 * @property int $version
 *
 * @method static Builder<ProcurementCase> open()
 */
final class ProcurementCase extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'procurement_cases';

    protected $fillable = [
        'workspace_id', 'status', 'version',


    ];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ProcurementCaseStatus::class];
    }

    /**
     * @param  Builder<ProcurementCase>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', ProcurementCaseStatus::OPEN);
    }
}
