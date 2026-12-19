<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payables\Models;

use App\Modules\Finance\Payables\Enums\PayableStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A payables moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $approved_by
 * @property int $paid_minor
 * @property PayableStatus $status
 * @property int $version
 *
 * @method static Builder<Payable> open()
 */
final class Payable extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'payables';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'approved_by',
        'paid_minor',

    ];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => PayableStatus::class];
    }

    /**
     * @param  Builder<Payable>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', PayableStatus::OPEN);
    }
}
