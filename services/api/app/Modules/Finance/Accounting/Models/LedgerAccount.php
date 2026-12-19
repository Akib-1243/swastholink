<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Models;

use App\Modules\Finance\Accounting\Enums\LedgerAccountStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A ledger accounts moving through its approved steps.
 *
 * @property string $id
 * @property string $workspace_id
 * @property LedgerAccountStatus $status
 * @property int $version
 *
 * @method static Builder<LedgerAccount> open()
 */
final class LedgerAccount extends Model
{
    use HasSteps;
    use HasUuids;

    protected $table = 'ledger_accounts';

    protected $fillable = [
        'workspace_id', 'status', 'version',


    ];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => LedgerAccountStatus::class];
    }

    /**
     * @param  Builder<LedgerAccount>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', LedgerAccountStatus::OPEN);
    }
}
