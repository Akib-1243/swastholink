<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Resources;

use App\Modules\Finance\Accounting\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A ledger account as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin LedgerAccount
 */
final class LedgerAccountResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LedgerAccount $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'workspaceId' => $record->workspace_id,
            'code' => $record->code,
            'name' => $record->name,
            'accountType' => $record->account_type,
            'currency' => $record->currency,
            'parentId' => $record->parent_id,
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
