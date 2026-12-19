<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Distribution\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One line of a distribution order, a row of `distribution_items`.
 *
 * @property string $id
 * @property string $distribution_id
 * @property string $batch_id
 * @property string $quantity
 */
final class DistributionItem extends Model
{
    use HasUuids;

    protected $table = 'distribution_items';

    protected $fillable = [
        'distribution_id',
        'batch_id',
        'quantity',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        ];
    }
}
