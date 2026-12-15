<?php

declare(strict_types=1);

namespace App\Shared\Catalog;

use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Reads a shared list. Retired entries are visible only to the people who maintain it. */
final class CatalogList
{
    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $entries
     * @return LengthAwarePaginator<int, TModel>
     */
    public static function page(Request $request, Builder $entries, bool $maintainer): LengthAwarePaginator
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', 'in:active,inactive'],
        ]);
        $status = $maintainer ? ($filters['status'] ?? null) : 'active';
        $entries->when($status, fn ($q) => $q->where('status', $status));
        SearchTerm::apply($entries, ['name', 'code'], $filters['search'] ?? null);

        return $entries->orderBy('name')->orderBy('id')->paginate(Page::size($request));
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $entries
     * @return TModel
     */
    public static function find(Builder $entries, string $id, bool $maintainer): Model
    {
        return $entries->when(! $maintainer, fn ($q) => $q->where('status', 'active'))->findOrFail($id);
    }
}
