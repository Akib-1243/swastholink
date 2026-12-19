<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Promotions\Controllers;

use App\Modules\HealthcareAccess\Promotions\Actions\CreatePromotion;
use App\Modules\HealthcareAccess\Promotions\Models\Promotion;
use App\Modules\HealthcareAccess\Promotions\Policies\PromotionPolicy;
use App\Modules\HealthcareAccess\Promotions\Queries\PromotionQuery;
use App\Modules\HealthcareAccess\Promotions\Requests\StorePromotionRequest;
use App\Modules\HealthcareAccess\Promotions\Requests\UpdatePromotionRequest;
use App\Modules\HealthcareAccess\Promotions\Resources\PromotionResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The promotion records of a workspace: list, read, create, change. */
final class PromotionController
{
    public function __construct(
        private PromotionQuery $records,
        private PromotionPolicy $policy,
        private CreatePromotion $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, PromotionResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StorePromotionRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add promotion records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), PromotionPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'promotion.create', 'promotion', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdatePromotionRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, PromotionPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'promotion.update', 'promotion', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Promotion
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Promotion $record, int $status = 200): JsonResponse
    {
        return response()->json((new PromotionResource($record))->resolve($request), $status);
    }
}
