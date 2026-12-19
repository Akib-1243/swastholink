<?php

declare(strict_types=1);

namespace App\Shared\Records;

use Illuminate\Support\Str;

/**
 * Values the server sets on a record and never takes from a form.
 */
final class ServerValues
{
    /** A reference people can read out, for example `CLM-261219-4F7Q2K`. */
    public static function number(string $prefix): string
    {
        return $prefix.'-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
    }

    /** A keyed hash, so a value can be matched without being stored in plain. */
    public static function digest(string $value): string
    {
        return hash_hmac('sha256', Str::lower(trim($value)), (string) config('app.key'));
    }
}
