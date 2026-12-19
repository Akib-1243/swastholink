<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Models;

use App\Modules\Finance\Accounting\Enums\LedgerAccountStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `ledger_accounts`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $code
 * @property string $name
 * @property string $account_type
 * @property string $currency
 * @property string|null $parent_id
 * @property LedgerAccountStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class LedgerAccount extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'ledger_accounts';

    protected $fillable = [
        'workspace_id',
        'code',
        'name',
        'account_type',
        'currency',
        'parent_id',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'status' => LedgerAccountStatus::class,
        ];
    }
}
