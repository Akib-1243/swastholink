<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Models;

use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;
use App\Modules\Diagnostics\Laboratory\Enums\LaboratoryWorkStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One test on the work list of a laboratory.
 *
 * @property string $workspace_id
 * @property string|null $specimen_id
 * @property string|null $assigned_to
 * @property string|null $bench
 * @property LaboratoryWorkStatus $status
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property-read User|null $assignee
 */
final class LaboratoryWorkItem extends DiagnosticWorkRecord
{
    protected $fillable = ['order_item_id', 'workspace_id', 'specimen_id', 'assigned_to', 'bench', 'status', 'started_at', 'finished_at'];

    protected $attributes = ['status' => 'queued', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => LaboratoryWorkStatus::class, 'started_at' => 'datetime', 'finished_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
