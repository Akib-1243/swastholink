<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Controllers;

use App\Modules\HealthcareAccess\Availability\Actions\CreateOfferingAvailability;
use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Availability\Policies\OfferingAvailabilityPolicy;
use App\Modules\HealthcareAccess\Availability\Queries\OfferingAvailabilityQuery;
use App\Modules\HealthcareAccess\Availability\Requests\StoreOfferingAvailabilityRequest;
use App\Modules\HealthcareAccess\Availability\Requests\UpdateOfferingAvailabilityRequest;
use App\Modules\HealthcareAccess\Availability\Resources\OfferingAvailabilityResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The offering availability records of a workspace: list, read, create, change. */
final class OfferingAvailabilityController
{
    public function __construct(
        private OfferingAvailabilityQuery $records,
        private OfferingAvailabilityPolicy $policy,
        private CreateOfferingAvailability $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, OfferingAvailabilityResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreOfferingAvailabilityRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add offering availability records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), OfferingAvailabilityPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'offering_availability.create', 'offering_availability', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateOfferingAvailabilityRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        // A window keeps room for the bookings it already holds, and ends after it starts.
        abort_if(isset($changes['capacity']) && $changes['capacity'] < $record->booked_count, 422, 'The capacity cannot be less than the bookings already made.');
        abort_unless(($changes['ends_at'] ?? $record->ends_at) > ($changes['starts_at'] ?? $record->starts_at), 422, 'The window must end after it starts.');
        $this->policy->assertReferences($actor, $changes, OfferingAvailabilityPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'offering_availability.update', 'offering_availability', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): OfferingAvailability
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, OfferingAvailability $record, int $status = 200): JsonResponse
    {
        return response()->json((new OfferingAvailabilityResource($record))->resolve($request), $status);
    }
}
