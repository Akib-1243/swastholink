<?php

declare(strict_types=1);

namespace App\Modules\Finance\Ledgers\Controllers;

use App\Modules\Finance\Ledgers\Actions\CreateJournalEntry;
use App\Modules\Finance\Ledgers\Enums\JournalEntryStatus;
use App\Modules\Finance\Ledgers\Models\JournalEntry;
use App\Modules\Finance\Ledgers\Policies\JournalEntryPolicy;
use App\Modules\Finance\Ledgers\Queries\JournalEntryQuery;
use App\Modules\Finance\Ledgers\Requests\StoreJournalEntryRequest;
use App\Modules\Finance\Ledgers\Resources\JournalEntryResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** The journal entry records of a workspace: list, read, create. */
final class JournalEntryController
{
    public function __construct(
        private JournalEntryQuery $records,
        private JournalEntryPolicy $policy,
        private CreateJournalEntry $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, JournalEntryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreJournalEntryRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add journal entry records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), JournalEntryPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'journal_entry.create', 'journal_entry', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** The record is posted. */
    public function post(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $user = $this->user($request);
        abort_unless($this->policy->mayManage($user, $record), 403, 'You may not change this record.');

        // The design refuses to post unless the lines balance.
        $totals = DB::table('journal_lines')->where('journal_id', $record->id)
            ->selectRaw('coalesce(sum(debit_minor), 0) as debit, coalesce(sum(credit_minor), 0) as credit')->first();
        abort_if((int) $totals->debit !== (int) $totals->credit, 409, 'A journal entry may only be posted when debit equals credit.');
        abort_if((int) $totals->debit === 0, 409, 'A journal entry may only be posted when it has lines.');
        $record->step($request->integer('version'), JournalEntryStatus::Posted, fn (): array => [
            'posted_at' => now(),
            'posted_by' => $user->id,
        ]);
        $this->audit->record($request, 'journal_entry.post', 'journal_entry', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record);
    }

    private function find(Request $request, string $id): JournalEntry
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, JournalEntry $record, int $status = 200): JsonResponse
    {
        return response()->json((new JournalEntryResource($record))->resolve($request), $status);
    }
}
