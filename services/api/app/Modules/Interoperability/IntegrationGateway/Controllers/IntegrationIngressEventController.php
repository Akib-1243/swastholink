<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Controllers;

use App\Modules\Interoperability\IntegrationGateway\Actions\CreateIntegrationIngressEvent;
use App\Modules\Interoperability\IntegrationGateway\Models\IntegrationIngressEvent;
use App\Modules\Interoperability\IntegrationGateway\Policies\IntegrationIngressEventPolicy;
use App\Modules\Interoperability\IntegrationGateway\Queries\IntegrationIngressEventQuery;
use App\Modules\Interoperability\IntegrationGateway\Requests\StoreIntegrationIngressEventRequest;
use App\Modules\Interoperability\IntegrationGateway\Resources\IntegrationIngressEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The integration ingress event records of a workspace: list, read, create. */
final class IntegrationIngressEventController
{
    public function __construct(
        private IntegrationIngressEventQuery $records,
        private IntegrationIngressEventPolicy $policy,
        private CreateIntegrationIngressEvent $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, IntegrationIngressEventResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreIntegrationIngressEventRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add integration ingress event records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), IntegrationIngressEventPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'integration_ingress_event.create', 'integration_ingress_event', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    private function find(Request $request, string $id): IntegrationIngressEvent
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, IntegrationIngressEvent $record, int $status = 200): JsonResponse
    {
        return response()->json((new IntegrationIngressEventResource($record))->resolve($request), $status);
    }
}
