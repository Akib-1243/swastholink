<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Controllers;

use App\Modules\Interoperability\PatientMatching\Models\ExternalIdentifier;
use App\Modules\Interoperability\PatientMatching\Policies\ExternalIdentifierPolicy;
use App\Modules\Interoperability\PatientMatching\Queries\ExternalIdentifierQuery;
use App\Modules\Interoperability\PatientMatching\Resources\ExternalIdentifierResource;
use App\Modules\Interoperability\PatientMatching\Services\ExternalIdentifierService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Partner id mappings (gap G-11): list, read, and map an external id to one of our records.
 *
 * `POST` is the upsert an inbound connector calls: the same connection + entity type + external value with the
 * same record returns the existing row (200); a different record is a conflict (409).
 */
final class ExternalIdentifierController
{
    public function __construct(
        private ExternalIdentifierQuery $records,
        private ExternalIdentifierPolicy $policy,
        private ExternalIdentifierService $identifiers,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ExternalIdentifierResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->records->visibleTo($this->user($request))->findOrFail($id);

        return response()->json((new ExternalIdentifierResource($record))->resolve($request));
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not map external identifiers.');

        $input = $request->validate([
            'connectionId' => ['required', 'uuid'],
            'entityType' => ['required', 'string', Rule::in(ExternalIdentifier::ENTITY_TYPES)],
            'entityId' => ['required', 'uuid'],
            'externalValue' => ['required', 'string', 'max:190'],
        ]);

        $this->policy->assertReferences($actor, ['connection_id' => $input['connectionId']], ExternalIdentifierPolicy::REFERENCES);

        $record = $this->identifiers->map(
            (string) $input['connectionId'],
            (string) $input['entityType'],
            (string) $input['entityId'],
            trim((string) $input['externalValue']),
        );

        // Checked after the insert, inside the transaction, so a row placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not map identifiers there.');

        if ($record->wasRecentlyCreated) {
            $this->audit->record($request, 'external_identifier.create', 'external_identifier', $record->id);
        }

        return response()->json(
            (new ExternalIdentifierResource($record->refresh()))->resolve($request),
            $record->wasRecentlyCreated ? 201 : 200,
        );
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
