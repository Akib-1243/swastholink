<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Resources;

use App\Modules\Finance\Payments\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Payment
 */
final class PaymentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Payment $payment */
        $payment = $this->resource;

        return [
            'id' => $payment->id,
            'version' => $payment->version,
            'invoiceId' => $payment->invoice_id,
            'patientId' => $payment->patient_id,
            'providerReference' => $payment->provider_reference,
            'amountMinor' => $payment->amount_minor,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'createdAt' => $payment->created_at?->toIso8601ZuluString(),
        ];
    }
}
