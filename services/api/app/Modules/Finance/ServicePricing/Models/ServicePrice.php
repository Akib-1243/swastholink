<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `service_prices`.
 *
 * @property string $id
 * @property string|null $service_offering_id
 * @property string|null $test_offering_id
 * @property string|null $package_id
 * @property int $amount_minor
 * @property string $currency
 * @property \Illuminate\Support\Carbon $effective_from
 * @property \Illuminate\Support\Carbon|null $effective_until
 * @property string $created_by
 * @property string|null $product_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ServicePrice extends Model
{
    use HasUuids;

    protected $table = 'service_prices';

    protected $fillable = [
        'service_offering_id',
        'test_offering_id',
        'package_id',
        'amount_minor',
        'currency',
        'effective_from',
        'effective_until',
        'created_by',
        'product_id',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'effective_from' => 'datetime',
            'effective_until' => 'datetime',
        ];
    }
}
