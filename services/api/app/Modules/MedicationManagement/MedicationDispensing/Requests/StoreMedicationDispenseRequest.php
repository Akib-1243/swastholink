<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationDispensing\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;
use App\Shared\Http\Timestamp;

/** With a prescription line, the patient and the unit come from the line. */
final class StoreMedicationDispenseRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return [
            'workspaceId' => ['required', 'uuid'],
            'prescriptionItemId' => ['sometimes', 'nullable', 'uuid'],
            'patientId' => ['required_without:prescriptionItemId', 'prohibits:prescriptionItemId', 'uuid'],
            'medicationId' => ['required', 'uuid'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:100000', 'decimal:0,3'],
            'unit' => ['required_without:prescriptionItemId', 'prohibits:prescriptionItemId', 'string', 'max:32'],
            'dispensedAt' => ['sometimes', 'required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes'],
            'refillRequestId' => ['sometimes', 'nullable', 'uuid'],
            // Takes the medicine from stock. Without them the stock does not change.
            'warehouseId' => ['required_with:batchId', 'nullable', 'uuid'],
            'batchId' => ['required_with:warehouseId', 'nullable', 'uuid'],
            // Made by the caller. Sending it again returns the same dispense, so a retry never hands out twice.
            'idempotencyKey' => ['required', 'uuid'],
        ];
    }
}
