<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataRetention\Models\ProcessingRecord;
use App\Modules\Privacy\DataRetention\Policies\ProcessingRecordPolicy;
use App\Modules\Privacy\DataRetention\Queries\ProcessingRecordQuery;
use App\Modules\Privacy\DataRetention\Resources\ProcessingRecordResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Records of processing activities (PDPO s.18–19, gap G-06): list, read and record. */
final class ProcessingRecordController
{
    public function __construct(
        private ProcessingRecordQuery $records,
        private ProcessingRecordPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['workspaceId' => ['sometimes', 'nullable', 'uuid']]);
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ProcessingRecordResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->records->visibleTo($this->user($request))->findOrFail($id);

        return response()->json((new ProcessingRecordResource($record))->resolve($request));
    }

    /** A manager records one processing activity; it is kept for at least five years (PDPO s.18–19). */
    public function store(Request $request): JsonResponse
    {
        $actor = $this->user($request);
        $input = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'purpose' => ['required', 'string', 'max:190'],
            'dataCategories' => ['required', 'array', 'min:1', 'max:20'],
            'dataCategories.*' => ['required', 'string', 'max:64', 'distinct'],
            'legalBasis' => ['required', 'string', Rule::in(ProcessingRecord::LEGAL_BASES)],
            'retentionDays' => ['required', 'integer', 'min:'.ProcessingRecord::MIN_RETENTION_DAYS, 'max:36500'],
            'crossBorderTransfer' => ['sometimes', 'boolean'],
        ]);

        $workspaceId = $input['workspaceId'] ?? null;
        abort_unless($this->policy->manage($actor, $workspaceId), 403, 'You may not record a processing activity here.');

        $record = ProcessingRecord::query()->create([
            'workspace_id' => $workspaceId,
            'purpose' => $input['purpose'],
            'data_categories' => array_values($input['dataCategories']),
            'legal_basis' => $input['legalBasis'],
            'retention_days' => (int) $input['retentionDays'],
            'cross_border_transfer' => (bool) ($input['crossBorderTransfer'] ?? false),
            'recorded_by' => $actor->id,
        ]);
        $this->audit->record($request, 'processing_record.create', 'processing_record', $record->id, workspaceId: $record->workspace_id);

        return response()->json((new ProcessingRecordResource($record->refresh()))->resolve($request), 201);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
