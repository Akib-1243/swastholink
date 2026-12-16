<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Controllers;

use App\Modules\Platform\Configuration\Actions\CreateWorkspaceSetting;
use App\Modules\Platform\Configuration\Actions\UpdateWorkspaceSetting;
use App\Modules\Platform\Configuration\Models\WorkspaceSetting;
use App\Modules\Platform\Configuration\Queries\WorkspaceSettingQuery;
use App\Modules\Platform\Configuration\Requests\StoreWorkspaceSettingRequest;
use App\Modules\Platform\Configuration\Requests\UpdateWorkspaceSettingRequest;
use App\Modules\Platform\Configuration\Resources\WorkspaceSettingResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class WorkspaceSettingController
{
    public function __construct(private WorkspaceSettingQuery $settings) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => ['sometimes', 'nullable', 'uuid']]);

        return Page::response($request, $this->settings->paginate($request->user(), $filters, Page::size($request)), WorkspaceSettingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->settings->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreWorkspaceSettingRequest $request, CreateWorkspaceSetting $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateWorkspaceSettingRequest $request, string $id, UpdateWorkspaceSetting $update): JsonResponse
    {
        $setting = $this->settings->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $setting);

        return $this->respond($request, $setting);
    }

    private function respond(Request $request, WorkspaceSetting $setting, int $status = 200): JsonResponse
    {
        return response()->json((new WorkspaceSettingResource($setting))->resolve($request), $status);
    }
}
