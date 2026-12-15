<?php

declare(strict_types=1);

namespace App\Shared\Http;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/** Moments sent by a client. The time zone is required, and the database stores UTC. */
final class Timestamp
{
    /** Not `date_format`: with several formats, Laravel's `after` and `before` understand only the first. */
    public const array RULES = ['bail', 'string', 'regex:/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(\.\d{1,6})?(Z|[+-]\d\d:\d\d)$/D', 'date'];

    public static function from(FormRequest $request, string $field): ?Carbon
    {
        $value = $request->validated($field);

        return is_string($value) ? Carbon::parse($value)->utc() : null;
    }
}
