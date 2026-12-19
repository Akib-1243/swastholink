<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Controllers;

use App\Modules\HealthcareAccess\Listings\Actions\CreateListing;
use App\Modules\HealthcareAccess\Listings\Models\Listing;
use App\Modules\HealthcareAccess\Listings\Policies\ListingPolicy;
use App\Modules\HealthcareAccess\Listings\Queries\ListingQuery;
use App\Modules\HealthcareAccess\Listings\Requests\StoreListingRequest;
use App\Modules\HealthcareAccess\Listings\Requests\UpdateListingRequest;
use App\Modules\HealthcareAccess\Listings\Resources\ListingResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The listing records of a workspace: list, read, create, change. */
final class ListingController
{
    public function __construct(
        private ListingQuery $records,
        private ListingPolicy $policy,
        private CreateListing $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ListingResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreListingRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add listing records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ListingPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'listing.create', 'listing', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateListingRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, ListingPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'listing.update', 'listing', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): Listing
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Listing $record, int $status = 200): JsonResponse
    {
        return response()->json((new ListingResource($record))->resolve($request), $status);
    }
}
