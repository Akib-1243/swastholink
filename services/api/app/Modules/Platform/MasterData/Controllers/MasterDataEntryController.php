<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\MasterData\Models\AdministrativeArea;
use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use App\Modules\Platform\MasterData\Policies\MasterDataEntryPolicy;
use App\Modules\Platform\MasterData\Queries\MasterDataEntryQuery;
use App\Modules\Platform\MasterData\Requests\SaveMasterDataEntryRequest;
use App\Modules\Platform\MasterData\Resources\MasterDataEntryResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class MasterDataEntryController
{
    public function __construct(
        private MasterDataEntryQuery $entries,
        private MasterDataEntryPolicy $policy,
        private AuditService $audit,
    ) {}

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

    /**
     * A new value of a short shared list.
     *
     * Administrative areas come from the national code list, so they are read
     * but not written here.
     */
    public function store(SaveMasterDataEntryRequest $request): JsonResponse
    {
        abort_unless($this->policy->view($request->user()), 403);

        $attributes = $request->entryAttributes();

        abort_if($attributes['namespace'] === AdministrativeArea::LIST, 422, 'Administrative areas come from the national code list.');

        $entry = MasterDataEntry::query()->create($attributes);
        $this->audit->record($request, 'master_data.create', 'master_data_entry', $entry->id);

        return response()->json((new MasterDataEntryResource($entry->refresh()))->resolve($request), 201);
    }

    /** A change to one value of a short shared list. */
    public function update(SaveMasterDataEntryRequest $request, string $id): JsonResponse
    {
        abort_unless($this->policy->view($request->user()), 403);

        $entry = MasterDataEntry::query()->find($id);

        abort_if($entry === null, 404, 'That entry is not in a shared list.');

        $entry->changeAtVersion((int) $request->validated('version'), $request->entryAttributes());
        $this->audit->record($request, 'master_data.update', 'master_data_entry', $entry->id);

        return response()->json((new MasterDataEntryResource($entry->refresh()))->resolve($request));
    }
}
