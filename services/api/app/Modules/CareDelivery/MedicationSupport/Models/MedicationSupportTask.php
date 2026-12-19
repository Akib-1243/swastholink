<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\MedicationSupport\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\MedicationSupport\Enums\MedicationSupportStatus;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One dose the care team helps the patient to take.
 *
 * @property string $prescription_item_id
 * @property Carbon $due_at
 * @property Carbon|null $confirmed_at
 * @property string|null $confirmed_by
 * @property MedicationSupportStatus $status
 * @property-read PrescriptionItem $item
 * @property-read User|null $confirmer
 */
final class MedicationSupportTask extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'prescription_item_id', 'due_at', 'confirmed_at', 'confirmed_by', 'status'];

    protected $attributes = ['status' => 'due', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['due_at' => 'datetime', 'confirmed_at' => 'datetime', 'status' => MedicationSupportStatus::class];
    }

    /**
     * @return BelongsTo<PrescriptionItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class, 'prescription_item_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
