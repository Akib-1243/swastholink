<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string|null $prescription_item_id
 * @property string $medication_name
 * @property string|null $dose_text
 * @property string $source
 * @property string $decision
 * @property string|null $reason
 */
final class MedicationReconciliationItem extends Model
{
    use HasUuids;

    public const array SOURCES = ['prescription', 'patient', 'other'];

    public const array DECISIONS = ['continue', 'change', 'stop'];

    protected $fillable = ['prescription_item_id', 'medication_name', 'dose_text', 'source', 'decision', 'reason'];
}
