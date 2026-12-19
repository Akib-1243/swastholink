<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Models;

use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;
use App\Modules\Diagnostics\SpecimenManagement\Enums\SpecimenStatus;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A sample for one test. The accession number is written on the tube.
 *
 * @property string $workspace_id
 * @property string $accession_number
 * @property string $specimen_type
 * @property SpecimenStatus $status
 * @property Carbon|null $collected_at
 * @property string|null $collected_by
 * @property Carbon|null $received_at
 * @property string|null $rejected_reason_code
 * @property-read User|null $collector
 */
final class Specimen extends DiagnosticWorkRecord
{
    protected $fillable = ['order_item_id', 'workspace_id', 'accession_number', 'specimen_type', 'status', 'collected_at', 'collected_by', 'received_at', 'rejected_reason_code'];

    protected $attributes = ['status' => 'expected', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => SpecimenStatus::class, 'collected_at' => 'datetime', 'received_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
}
