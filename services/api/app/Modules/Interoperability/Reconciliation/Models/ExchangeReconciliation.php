<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Reconciliation\Models;

use App\Modules\Interoperability\Reconciliation\Enums\ExchangeReconciliationStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `exchange_reconciliations`.
 *
 * @property string $id
 * @property string $exchange_id
 * @property string $difference_code
 * @property string|null $reviewer_id
 * @property string|null $resolution_code
 * @property \Illuminate\Support\Carbon|null $resolved_at
 * @property ExchangeReconciliationStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ExchangeReconciliation extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'exchange_reconciliations';

    protected $fillable = [
        'exchange_id',
        'difference_code',
        'reviewer_id',
        'resolution_code',
        'resolved_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'version' => 'integer',
            'status' => ExchangeReconciliationStatus::class,
        ];
    }
}
