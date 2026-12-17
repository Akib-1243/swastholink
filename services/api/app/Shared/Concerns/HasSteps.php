<?php

declare(strict_types=1);

namespace App\Shared\Concerns;

use App\Shared\Contracts\StepStatus;
use Closure;
use Illuminate\Database\Eloquent\Model;

/**
 * A record that moves through fixed steps, for example from draft to submitted to approved.
 *
 * @mixin Model
 *
 * @property StepStatus $status
 */
trait HasSteps
{
    use HasVersion;

    /**
     * Call inside a transaction, after the access check.
     *
     * @param  (Closure(): array<string, mixed>)|null  $changes  Runs after the row is locked, for checks and extra columns.
     */
    public function step(int $expected, StepStatus $next, ?Closure $changes = null): void
    {
        $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());
        $this->refresh();
        abort_unless($this->version === $expected, 409, 'This record was changed by someone else. Reload it and try again.');
        abort_unless($this->status->canBecome($next), 409, "This cannot be done while the status is {$this->status->value}.");

        $this->changeAtVersion($expected, ['status' => $next, ...($changes === null ? [] : $changes())]);
    }
}
