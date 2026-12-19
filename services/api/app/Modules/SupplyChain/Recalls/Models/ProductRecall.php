<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Models;

use App\Modules\SupplyChain\Recalls\Enums\ProductRecallStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `product_recalls`.
 *
 * @property string $id
 * @property string $batch_id
 * @property string|null $reference
 * @property string $reason
 * @property string $severity
 * @property string $initiated_by
 * @property \Illuminate\Support\Carbon $initiated_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property ProductRecallStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ProductRecall extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'product_recalls';

    protected $fillable = [
        'batch_id',
        'reference',
        'reason',
        'severity',
        'initiated_by',
        'initiated_at',
        'closed_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'initiated_at' => 'datetime',
            'closed_at' => 'datetime',
            'version' => 'integer',
            'status' => ProductRecallStatus::class,
        ];
    }
}
