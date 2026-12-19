<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Models;

use App\Modules\SupplyChain\Requisitions\Enums\RequisitionStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A requisitions moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property string|null $requested_by
 * @property string|null $approved_by
 * @property RequisitionStatus $status
 * @property int $version
 *
 * @method static Builder<Requisition> open()
 */
final class Requisition extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'requisitions';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'approved_by',
        'approved_at',
        'requested_by', 'approved_by',
    ];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => RequisitionStatus::class];
    }

    /**
     * @param  Builder<Requisition>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', RequisitionStatus::OPEN);
    }
}
