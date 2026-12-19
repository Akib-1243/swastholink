<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Search\Controllers;

use App\Modules\SharedServices\Search\Queries\SearchQuery;
use App\Modules\SharedServices\Search\Resources\SearchResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** SL-API-715: one search across the public parts of the product. */
final class SearchController
{
    public function __invoke(Request $request, SearchQuery $search): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
            'kind' => ['sometimes', 'nullable', Rule::in(SearchQuery::KINDS)],
        ]);

        return Page::response($request, $search->paginate($filters, Page::size($request)), SearchResource::class);
    }
}
