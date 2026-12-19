<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Models;

use App\Modules\HealthcareAccess\Promotions\Enums\PromotionStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `promotions`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $code
 * @property string $title
 * @property string $discount_kind
 * @property string|null $percent_off
 * @property int|null $amount_minor
 * @property string|null $currency
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property int|null $usage_limit
 * @property int $used_count
 * @property PromotionStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Promotion extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'promotions';

    protected $fillable = [
        'workspace_id',
        'code',
        'title',
        'discount_kind',
        'percent_off',
        'amount_minor',
        'currency',
        'starts_at',
        'ends_at',
        'usage_limit',
        'used_count',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft', 'used_count' => 0];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'version' => 'integer',
            'status' => PromotionStatus::class,
        ];
    }
}
