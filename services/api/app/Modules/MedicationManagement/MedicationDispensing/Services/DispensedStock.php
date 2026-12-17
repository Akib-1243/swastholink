<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Services;

use App\Modules\MedicationManagement\MedicationDispensing\Models\MedicationDispense;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use App\Modules\SupplyChain\Inventory\Models\StockMovement;
use App\Modules\SupplyChain\Inventory\Services\StockLedger;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use Illuminate\Validation\ValidationException;

/** Takes dispensed medicine from the shelf, and puts it back when the entry was wrong. Call inside a transaction. */
final class DispensedStock
{
    public function __construct(private StockLedger $ledger) {}

    public function take(MedicationDispense $dispense, string $warehouseId, string $batchId, User $user): StockMovement
    {
        if (! Warehouse::query()->whereKey($warehouseId)->where('workspace_id', $dispense->workspace_id)->exists()) {
            throw ValidationException::withMessages(['warehouseId' => ['This warehouse does not belong to the workspace.']]);
        }
        $this->ledger->lock($warehouseId);
        $batch = ProductBatch::query()->with('product')->lockForUpdate()->find($batchId);
        if ($batch === null || ! $batch->product->usableIn($dispense->workspace_id) || $batch->product->medication_id !== $dispense->medication_id) {
            throw ValidationException::withMessages(['batchId' => ['This batch does not hold the dispensed medicine.']]);
        }
        // Ten boxes are not ten tablets.
        if (mb_strtolower(trim($batch->product->unit)) !== mb_strtolower(trim($dispense->unit))) {
            throw ValidationException::withMessages(['batchId' => ["This batch is counted in {$batch->product->unit}, not in {$dispense->unit}."]]);
        }
        abort_unless($batch->usableOn($dispense->dispensed_at), 409, 'This batch is expired or held back, so it cannot be dispensed.');

        return $this->ledger->move($warehouseId, $batch->id, -(float) $dispense->quantity, StockMovementType::Dispense, $user, $dispense->dispensed_at, "dispense:{$dispense->id}",
            ['source_type' => 'medication_dispense', 'source_id' => $dispense->id]);
    }

    /** Nothing really left the shelf. Medicine a patient brings back is another case and never comes here. */
    public function putBack(MedicationDispense $dispense, User $user): void
    {
        $taken = $dispense->stockMovement;
        if ($taken !== null) {
            $this->ledger->move($taken->warehouse_id, $taken->batch_id, -(float) $taken->quantity_delta, StockMovementType::Adjustment, $user, now(), "undo:{$dispense->id}",
                ['reason_code' => 'dispensed_in_error', 'source_type' => 'medication_dispense', 'source_id' => $dispense->id]);
        }
    }
}
