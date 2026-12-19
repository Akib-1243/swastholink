<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Refills\Models;

use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionLineRecord;
use App\Modules\MedicationManagement\Refills\Enums\RefillRequestStatus;
use Illuminate\Support\Carbon;

/**
 * A request for one more supply of a line.
 *
 * @property string $requested_by
 * @property string|null $pharmacy_workspace_id
 * @property RefillRequestStatus $status
 * @property Carbon $requested_at
 * @property string|null $answered_by
 * @property Carbon|null $answered_at
 * @property string|null $reason_code
 */
final class RefillRequest extends PrescriptionLineRecord
{
    protected $fillable = ['prescription_item_id', 'requested_by', 'pharmacy_workspace_id', 'status', 'requested_at', 'answered_by', 'answered_at', 'reason_code'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => RefillRequestStatus::class, 'requested_at' => 'datetime', 'answered_at' => 'datetime'];
    }

    /** How many extra supplies of this line the prescriber has approved. */
    public static function approvedFor(string $itemId): int
    {
        return self::query()->where('prescription_item_id', $itemId)->whereIn('status', [RefillRequestStatus::Approved, RefillRequestStatus::Dispensed])->count();
    }
}
