<?php

declare(strict_types=1);

namespace App\Modules\Finance\Billing\Resources;

use App\Modules\Finance\Billing\Models\BillingAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BillingAccount
 */
final class BillingAccountResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BillingAccount $account */
        $account = $this->resource;

        return [
            'id' => $account->id,
            'version' => $account->version,
            'patientId' => $account->patient_id,
            'workspaceId' => $account->workspace_id,
            'currency' => $account->currency,
            'balanceMinor' => $account->balance_minor,
            'createdAt' => $account->created_at?->toIso8601ZuluString(),
        ];
    }
}
