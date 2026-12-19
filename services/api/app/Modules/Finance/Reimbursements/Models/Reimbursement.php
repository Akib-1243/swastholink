<?php

declare(strict_types=1);

namespace App\Modules\Finance\Reimbursements\Models;

use App\Modules\Finance\Reimbursements\Enums\ReimbursementStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `reimbursements`.
 *
 * @property string $id
 * @property string $claim_id
 * @property string|null $payment_id
 * @property string $currency
 * @property int $amount_minor
 * @property ReimbursementStatus $status
 * @property \Illuminate\Support\Carbon|null $received_at
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Reimbursement extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'reimbursements';

    protected $fillable = [
        'claim_id',
        'payment_id',
        'currency',
        'amount_minor',
        'status',
        'received_at',
    ];

    protected $attributes = ['version' => 1, 'status' => 'expected'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'received_at' => 'datetime',
            'version' => 'integer',
            'status' => ReimbursementStatus::class,
        ];
    }
}
