<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Models;

use App\Modules\Finance\Charges\Enums\ChargeStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A charges moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $void_reason_code
 * @property ChargeStatus $status
 * @property int $version
 *
 * @method static Builder<Charge> open()
 */
final class Charge extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'charges';

    protected $fillable = [
        'workspace_id', 'status', 'version',
        'void_reason_code',

    ];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ChargeStatus::class];
    }

    /**
     * @param  Builder<Charge>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', ChargeStatus::OPEN);
    }
}
