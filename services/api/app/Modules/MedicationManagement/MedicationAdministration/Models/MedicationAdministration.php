<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationAdministration\Models;

use App\Modules\MedicationManagement\MedicationAdministration\Enums\MedicationAdministrationStatus;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionLineRecord;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One dose that staff give, or plan to give.
 *
 * @property string $administered_by
 * @property Carbon|null $scheduled_at
 * @property Carbon|null $administered_at
 * @property string $dose_text
 * @property MedicationAdministrationStatus $status
 * @property string|null $reason_code
 * @property-read User|null $administrator
 */
final class MedicationAdministration extends PrescriptionLineRecord
{
    protected $fillable = ['prescription_item_id', 'administered_by', 'scheduled_at', 'administered_at', 'dose_text', 'status', 'reason_code'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'administered_at' => 'datetime', 'status' => MedicationAdministrationStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function administrator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administered_by');
    }
}
