<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Actions;

use App\Modules\Privacy\RecordSharing\Enums\ShareLinkStatus;
use App\Modules\Privacy\RecordSharing\Models\ShareLink;

/** Ends one share and leaves the consent as it is. Call inside a transaction. */
final class RevokeShareLink
{
    public function handle(ShareLink $share): void
    {
        ShareLink::query()->whereKey($share->id)->lockForUpdate()->sole();
        $share->refresh();
        abort_if($share->currentStatus() !== ShareLinkStatus::Active, 409, "This share is already {$share->currentStatus()->value}.");
        $share->update(['revoked_at' => now()]);
    }
}
