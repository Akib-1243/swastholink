<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\DischargeManagement\Models;

use App\Modules\HealthcareOperations\DischargeManagement\Enums\DischargeSummaryStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * The summary of a patient's stay, written before they leave.
 *
 * The summary belongs to the patient's record, and through it to the stay and
 * the workspace that stay happened in.
 *
 * @property string $id
 * @property string $record_id
 * @property string $stay_id
 * @property string $summary
 * @property string|null $follow_up_text
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property DischargeSummaryStatus $status
 * @property int $version
 */
final class DischargeSummary extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['record_id', 'stay_id', 'summary', 'follow_up_text', 'approved_by', 'approved_at', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'approved_at' => 'immutable_datetime',
            'status' => DischargeSummaryStatus::class,
        ];
    }
}
