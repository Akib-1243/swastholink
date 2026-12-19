<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Controllers;

use App\Modules\HealthcareAccess\Fulfillment\Actions\CreateFulfillmentEvent;
use App\Modules\HealthcareAccess\Fulfillment\Models\FulfillmentEvent;
use App\Modules\HealthcareAccess\Fulfillment\Policies\FulfillmentEventPolicy;
use App\Modules\HealthcareAccess\Fulfillment\Queries\FulfillmentEventQuery;
use App\Modules\HealthcareAccess\Fulfillment\Requests\StoreFulfillmentEventRequest;
use App\Modules\HealthcareAccess\Fulfillment\Resources\FulfillmentEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The fulfillment event records of a workspace: list, read, create. */
final class FulfillmentEventController
{
    public function __construct(
        private FulfillmentEventQuery $records,
        private FulfillmentEventPolicy $policy,
        private CreateFulfillmentEvent $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FulfillmentEventResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFulfillmentEventRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add fulfillment event records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FulfillmentEventPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'fulfillment_event.create', 'fulfillment_event', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): FulfillmentEvent
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FulfillmentEvent $record, int $status = 200): JsonResponse
    {
        return response()->json((new FulfillmentEventResource($record))->resolve($request), $status);
    }
}
