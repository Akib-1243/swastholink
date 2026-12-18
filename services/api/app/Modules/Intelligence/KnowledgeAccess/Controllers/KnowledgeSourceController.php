<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use App\Modules\Intelligence\KnowledgeAccess\Enums\KnowledgeSourceStatus;
use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use App\Modules\Intelligence\KnowledgeAccess\Policies\KnowledgeSourcePolicy;
use App\Modules\Intelligence\KnowledgeAccess\Queries\KnowledgeSourceQuery;
use App\Modules\Intelligence\KnowledgeAccess\Resources\KnowledgeSourceResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The documents the assistant may rely on.
 *
 * List, read and create keep the local synthetic contract. Approval and retirement
 * use the separately approved source state-change contract (SL-API-1020 and SL-API-1021).
 */
final class KnowledgeSourceController
{
    public function __construct(
        private KnowledgeSourceQuery $sources,
        private KnowledgeSourcePolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->index($request, 'knowledge');
    }

    public function show(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->show($request, 'knowledge');
    }

    public function store(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->create($request, 'knowledge');
    }

    /** The assistant may now rely on this source. */
    public function approve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $source = $this->find($request, $id);
        abort_unless($this->policy->approve($this->user($request), $source), 403, 'You may not approve this knowledge source.');

        $source->step($request->integer('version'), KnowledgeSourceStatus::Approved, fn (): array => [
            'reviewed_by' => $this->user($request)->id,
            'reviewed_at' => now(),
        ]);
        $this->audit->record($request, 'ai.knowledge.approve', 'knowledge_source', $source->id, workspaceId: $source->workspace_id);

        return $this->respond($request, $source);
    }

    /** The assistant may no longer rely on this source. */
    public function retire(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $source = $this->find($request, $id);
        abort_unless($this->policy->retire($this->user($request), $source), 403, 'You may not retire this knowledge source.');

        $source->step($request->integer('version'), KnowledgeSourceStatus::Retired);
        $this->audit->record($request, 'ai.knowledge.retire', 'knowledge_source', $source->id, workspaceId: $source->workspace_id);

        return $this->respond($request, $source);
    }

    private function find(Request $request, string $id): KnowledgeSource
    {
        return $this->sources->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, KnowledgeSource $source, int $status = 200): JsonResponse
    {
        return response()->json((new KnowledgeSourceResource($source))->resolve($request), $status);
    }
}
