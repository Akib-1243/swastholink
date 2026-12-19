<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Controllers;

use App\Modules\MedicalResponse\Readiness\Actions\CreateReadinessCheck;
use App\Modules\MedicalResponse\Readiness\Models\ReadinessCheck;
use App\Modules\MedicalResponse\Readiness\Policies\ReadinessCheckPolicy;
use App\Modules\MedicalResponse\Readiness\Queries\ReadinessCheckQuery;
use App\Modules\MedicalResponse\Readiness\Requests\StoreReadinessCheckRequest;
use App\Modules\MedicalResponse\Readiness\Resources\ReadinessCheckResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The readiness check records of a workspace: list, read, create. */
final class ReadinessCheckController
{
    public function __construct(
        private ReadinessCheckQuery $records,
        private ReadinessCheckPolicy $policy,
        private CreateReadinessCheck $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ReadinessCheckResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreReadinessCheckRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add readiness check records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ReadinessCheckPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'readiness_check.create', 'readiness_check', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): ReadinessCheck
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ReadinessCheck $record, int $status = 200): JsonResponse
    {
        return response()->json((new ReadinessCheckResource($record))->resolve($request), $status);
    }
}
