<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Controllers;

use App\Modules\Privacy\DataRetention\Resources\DataRetentionResource;
use App\Modules\Privacy\DataRetention\Services\DataRetentionService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * How long each kind of data is kept.
 *
 * A retention rule is policy, not personal data, so every signed-in account
 * reads the same rules. The registry also lists a `review` action, but it
 * names no reviewer role, so it stays unimplemented until that is settled.
 */
final class DataRetentionController
{
    public function __construct(private DataRetentionService $retention) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'scope' => ['sometimes', 'nullable', 'string', 'max:64'],
        ]);

        $page = $this->retention->paginate(Page::size($request), $filters['scope'] ?? null);

        return Page::response($request, $page, DataRetentionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $rule = $this->retention->find($id);

        return response()->json((new DataRetentionResource($rule))->resolve($request));
    }
}
