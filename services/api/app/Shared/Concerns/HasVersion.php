<?php

declare(strict_types=1);

namespace App\Shared\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Stops one editor from silently overwriting another.
 *
 * @mixin Model
 *
 * @property int $version
 */
trait HasVersion
{
    /**
     * Locks the row and changes it only if it is still the version the caller read.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function changeAtVersion(int $expected, array $attributes): void
    {
        $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());
        $this->refresh();
        abort_unless($this->version === $expected, 409, 'This record was changed by someone else. Reload it and try again.');
        $this->fill($attributes);
        $this->version = $expected + 1;
        $this->save();
    }
}
