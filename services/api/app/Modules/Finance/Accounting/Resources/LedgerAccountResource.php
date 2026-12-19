<?php

declare(strict_types=1);

namespace App\Modules\Finance\Accounting\Resources;

use App\Modules\Finance\Accounting\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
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
            'status' => $record->status->value,
            'version' => $record->version,
        ];
    }
}
