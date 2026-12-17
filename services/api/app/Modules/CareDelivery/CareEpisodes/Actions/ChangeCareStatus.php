<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Actions;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use Closure;

/** Moves a care record to its next status. Call inside a transaction, after the access check. */
final class ChangeCareStatus
{
    /**
     * @param  (Closure(): array<string, mixed>)|null  $changes  Runs after the row is locked, for checks and extra columns.
     */
    public function handle(CareRecord $record, int $version, CareStatus $next, ?Closure $changes = null): void
    {
        $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
        $record->refresh();
        abort_unless($record->version === $version, 409, 'This record was changed by someone else. Reload it and try again.');
        abort_unless($record->status->canBecome($next), 409, "This cannot be done while the status is {$record->status->value}.");

        $record->changeAtVersion($version, ['status' => $next, ...($changes === null ? [] : $changes())]);
    }
}
