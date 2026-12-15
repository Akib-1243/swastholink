<?php

declare(strict_types=1);

namespace App\Shared\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Case-insensitive "contains" search that treats % and _ as ordinary characters.
 */
final class SearchTerm
{
    /** The value for `lower(column) like ? escape '!'`, or null when there is nothing to search for. */
    public static function pattern(?string $term): ?string
    {
        $term = Str::lower(trim((string) $term));

        return $term === '' ? null : '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @param  non-empty-list<literal-string>  $columns  Fixed column names, never request input.
     */
    public static function apply(Builder $query, array $columns, ?string $term): void
    {
        $pattern = self::pattern($term);
        if ($pattern === null) {
            return;
        }
        $query->where(function (Builder $match) use ($columns, $pattern): void {
            foreach ($columns as $column) {
                $match->orWhereRaw("lower({$column}) like ? escape '!'", [$pattern]);
            }
        });
    }
}
