<?php

declare(strict_types=1);

namespace App\Modules\Finance\Charges\Controllers;

use App\Modules\Finance\Charges\Actions\CreateCharge;
use App\Modules\Finance\Charges\Enums\ChargeStatus;
use App\Modules\Finance\Charges\Models\Charge;
use App\Modules\Finance\Charges\Policies\ChargePolicy;
use App\Modules\Finance\Charges\Queries\ChargeQuery;
use App\Modules\Finance\Charges\Requests\StoreChargeRequest;
use App\Modules\Finance\Charges\Resources\ChargeResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The charge records of a workspace: list, read, create. */
final class ChargeController
{
    public function __construct(
        private ChargeQuery $records,
        private ChargePolicy $policy,
        private CreateCharge $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->audit->record($request, 'charge.read', 'charge', $record->id, workspaceId: $record->workspace_id);
        }

        return Page::response($request, $page, ChargeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->audit->record($request, 'charge.read', 'charge', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    public function store(StoreChargeRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add charge records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ChargePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'charge.create', 'charge', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is voided. */
    public function void(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');
        $reasonCode = $request->validate(['reasonCode' => ['required', 'string', 'max:64']])['reasonCode'];
        $record->step($request->integer('version'), ChargeStatus::Voided, fn (): array => [
            'void_reason_code' => $reasonCode,
        ]);
        $this->audit->record($request, 'charge.void', 'charge', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): Charge
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Charge $record, int $status = 200): JsonResponse
    {
        return response()->json((new ChargeResource($record))->resolve($request), $status);
    }
}
