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
    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @param  non-empty-list<literal-string>  $columns  Fixed column names, never request input.
     */
    public static function apply(Builder $query, array $columns, ?string $term): void
    {
        $term = Str::lower(trim((string) $term));
        if ($term === '') {
            return;
        }
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
        $query->where(function (Builder $match) use ($columns, $pattern): void {
            foreach ($columns as $column) {
                $match->orWhereRaw("lower({$column}) like ? escape '!'", [$pattern]);
            }
        });
    }
}
