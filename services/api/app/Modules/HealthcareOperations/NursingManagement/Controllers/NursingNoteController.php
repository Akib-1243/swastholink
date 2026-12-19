<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Controllers;

use App\Modules\HealthcareOperations\NursingManagement\Actions\CreateNursingNote;
use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use App\Modules\HealthcareOperations\NursingManagement\Policies\NursingNotePolicy;
use App\Modules\HealthcareOperations\NursingManagement\Queries\NursingNoteQuery;
use App\Modules\HealthcareOperations\NursingManagement\Requests\AmendNursingNoteRequest;
use App\Modules\HealthcareOperations\NursingManagement\Requests\StoreNursingNoteRequest;
use App\Modules\HealthcareOperations\NursingManagement\Resources\NursingNoteResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The nurses' notes about a patient during a shift. */
final class NursingNoteController
{
    public function __construct(
        private NursingNoteQuery $notes,
        private NursingNotePolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'stayId' => ['sometimes', 'nullable', 'uuid'],
        ]);

        return Page::response($request, $this->notes->paginate($this->user($request), $filters, Page::size($request)), NursingNoteResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /**
     * A note is not rewritten. An amendment is a new note that says what it
     * amends, so the original stays readable.
     */
    public function amend(AmendNursingNoteRequest $request, string $id): JsonResponse
    {
        $note = $this->find($request, $id);
        abort_unless($this->policy->amend($this->user($request), $note), 403, 'You may not amend this nursing note.');

        // A note is amended once. A second amendment would not say what it changed.
        abort_if($note->amends_note_id !== null, 409, 'This note is already an amendment.');

        $amendment = NursingNote::query()->create([
            'record_id' => $note->record_id,
            'stay_id' => $note->stay_id,
            'nurse_id' => $note->nurse_id,
            'shift' => $note->shift,
            'body' => $request->validated('body'),
            'amends_note_id' => $note->id,
        ]);
        $this->audit->record($request, 'nursing_note.amend', 'nursing_note', $amendment->id);

        return $this->respond($request, $amendment, 201);
    }

    /** Writes a nursing note for a stay, signed by the actor's professional profile. */
    public function store(StoreNursingNoteRequest $request, CreateNursingNote $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'nursing_note.create', 'nursing_note', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): NursingNote
    {
        return $this->notes->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, NursingNote $note, int $status = 200): JsonResponse
    {
        return response()->json((new NursingNoteResource($note))->resolve($request), $status);
    }
}
