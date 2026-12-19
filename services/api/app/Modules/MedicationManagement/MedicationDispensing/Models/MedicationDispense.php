<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationDispensing\Enums\MedicationDispenseStatus;
use App\Modules\MedicationManagement\Prescriptions\Models\PrescriptionItem;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Medicine a workspace handed to a patient. Without a prescription line it was sold over the counter.
 *
 * @property string|null $prescription_item_id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $dispensed_by
 * @property string $medication_id
 * @property string|null $stock_movement_id
 * @property string|null $batch_id
 * @property string $quantity
 * @property string $unit
 * @property Carbon $dispensed_at
 * @property MedicationDispenseStatus $status
 * @property string $idempotency_key
 * @property-read PrescriptionItem|null $item
 * @property-read MedicationCatalog $medication
 * @property-read User|null $dispenser
 * @property-read StockMovement|null $stockMovement
 * @property-read ProductBatch|null $batch
 */
final class MedicationDispense extends CareRecord
{
    protected $fillable = ['prescription_item_id', 'patient_id', 'workspace_id', 'dispensed_by', 'medication_id', 'stock_movement_id', 'batch_id', 'quantity', 'unit', 'dispensed_at', 'status', 'idempotency_key'];

    protected $attributes = ['status' => 'completed', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['dispensed_at' => 'datetime', 'status' => MedicationDispenseStatus::class];
    }

    /**
     * @return BelongsTo<PrescriptionItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class, 'prescription_item_id');
    }

    /**
     * @return BelongsTo<MedicationCatalog, $this>
     */
    public function medication(): BelongsTo
    {
        return $this->belongsTo(MedicationCatalog::class, 'medication_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function dispenser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    /**
     * @return BelongsTo<StockMovement, $this>
     */
    public function stockMovement(): BelongsTo
    {
        return $this->belongsTo(StockMovement::class);
    }

    /**
     * @return BelongsTo<ProductBatch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }
}
