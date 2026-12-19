<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $name
 * @property int $rate_basis_points
 * @property string $currency
 * @property int $version
 */
final class TaxRate extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'rate_basis_points', 'currency', 'code', 'rate_percent', 'effective_from', 'effective_until'];

    protected $table = 'tax_rates';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'rate_basis_points' => 'integer',
        'version' => 'integer',
        'rate_percent' => 'decimal:6',
        'effective_from' => 'date',
        'effective_until' => 'date',
    ];
}
