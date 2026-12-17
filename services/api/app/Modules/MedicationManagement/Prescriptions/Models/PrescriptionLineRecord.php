<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\Prescriptions\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Work on one line of a prescription. The patient and the workspace come from the prescription.
 *
 * @property string $prescription_item_id
 * @property-read PrescriptionItem $item
 */
abstract class PrescriptionLineRecord extends CareRecord
{
    /**
     * @return BelongsTo<PrescriptionItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class, 'prescription_item_id');
    }

    public function patientId(): string
    {
        return $this->item->prescription->patientRecord()->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->item->prescription->patientRecord()->workspace_id;
    }
}
