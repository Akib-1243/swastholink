<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Controllers;

use App\Modules\Platform\MasterData\Models\AdministrativeArea;
use App\Modules\Platform\MasterData\Policies\MasterDataEntryPolicy;
use App\Modules\Platform\MasterData\Queries\MasterDataEntryQuery;
use App\Modules\Platform\MasterData\Resources\MasterDataEntryResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class MasterDataEntryController
{
    public function __construct(private MasterDataEntryQuery $entries, private MasterDataEntryPolicy $policy) {}

    public function index(Request $request): JsonResponse
    {
        abort_unless($this->policy->view($request->user()), 403);
        /** @var array{namespace: string, search?: string|null, status?: string|null, level?: string|null, parentId?: string|null} $filters */
        $filters = $request->validate([
            'namespace' => ['required', 'string', 'max:64'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'nullable', 'in:active,retired'],
            'level' => ['sometimes', 'nullable', Rule::in(AdministrativeArea::LEVELS)],
            'parentId' => ['sometimes', 'nullable', 'uuid'],
        ]);

        return $filters['namespace'] === AdministrativeArea::LIST
            ? Page::response($request, $this->entries->areas($filters, Page::size($request)), MasterDataEntryResource::class)
            : Page::response($request, $this->entries->entries($filters, Page::size($request)), MasterDataEntryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        abort_unless($this->policy->view($request->user()), 403);

        return response()->json((new MasterDataEntryResource($this->entries->find($id)))->resolve($request));
    }
}
