<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use Illuminate\Session\DatabaseSessionHandler as LaravelSessionHandler;
use Illuminate\Support\Str;

/** Save the public revocation handle together with the encrypted session, including on first login. */
final class DatabaseSessionHandler extends LaravelSessionHandler
{
    protected function getDefaultPayload($data): array
    {
        $payload = parent::getDefaultPayload($data);
        $request = request();
        $handle = $request->hasSession() ? $request->session()->get('revocation_handle') : null;
        if (is_string($handle) && Str::isUuid($handle)) {
            $payload['revocation_handle'] = $handle;
        }

        return $payload;
    }
}
