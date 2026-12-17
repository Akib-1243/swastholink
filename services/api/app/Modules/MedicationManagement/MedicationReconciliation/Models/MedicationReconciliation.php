<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\MedicationManagement\MedicationReconciliation\Enums\MedicationReconciliationStatus;
use App\Modules\MedicationManagement\MedicationReconciliation\Enums\ReconciliationPoint;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * The list of everything a patient really takes, and what to do with each medicine.
 *
 * @property string|null $encounter_id
 * @property string $reviewer_id
 * @property ReconciliationPoint $point
 * @property Carbon|null $reconciled_at
 * @property MedicationReconciliationStatus $status
 * @property-read Collection<int, MedicationReconciliationItem> $items
 */
final class MedicationReconciliation extends ClinicalEntry
{
    protected $fillable = ['encounter_id', 'reviewer_id', 'point', 'reconciled_at', 'status'];

    protected $attributes = ['status' => 'draft'];

    protected $with = ['items'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['point' => ReconciliationPoint::class, 'reconciled_at' => 'datetime', 'status' => MedicationReconciliationStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::MedicationReconciliation;
    }

    /**
     * @return HasMany<MedicationReconciliationItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(MedicationReconciliationItem::class, 'reconciliation_id')->orderBy('medication_name')->orderBy('id');
    }
}
