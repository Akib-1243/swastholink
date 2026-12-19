<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Controllers;

use App\Modules\HealthcareOperations\WardManagement\Actions\CreateWard;
use App\Modules\HealthcareOperations\WardManagement\Enums\WardStatus;
use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use App\Modules\HealthcareOperations\WardManagement\Policies\WardPolicy;
use App\Modules\HealthcareOperations\WardManagement\Queries\WardQuery;
use App\Modules\HealthcareOperations\WardManagement\Requests\StoreWardRequest;
use App\Modules\HealthcareOperations\WardManagement\Requests\UpdateWardRequest;
use App\Modules\HealthcareOperations\WardManagement\Resources\WardResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The wards patients may be admitted to. */
final class WardController
{
    public function __construct(
        private WardQuery $wards,
        private WardPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'facilityId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(WardStatus::class)],
        ]);

        return Page::response($request, $this->wards->paginate($this->user($request), $filters, Page::size($request)), WardResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The ward is described or changed. */
    public function update(UpdateWardRequest $request, string $id): JsonResponse
    {
        $ward = $this->find($request, $id);
        abort_unless($this->policy->write($this->user($request), $ward), 403, 'You may not change this ward.');

        $ward->changeAtVersion($request->integer('version'), array_filter([
            'name' => $request->validated('name'),
            'ward_type' => $request->validated('wardType'),
            'gender_rule' => $request->validated('genderRule'),
            'status' => $request->validated('status'),
        ], static fn ($value): bool => $value !== null));
        $this->audit->record($request, 'ward.update', 'ward', $ward->id);

        return $this->respond($request, $ward);
    }

    /** Adds a ward to a facility the actor works in. */
    public function store(StoreWardRequest $request, CreateWard $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'ward.create', 'ward', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): Ward
    {
        return $this->wards->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Ward $ward, int $status = 200): JsonResponse
    {
        return response()->json((new WardResource($ward))->resolve($request), $status);
    }
}
