<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Actions;

use App\Modules\Intelligence\KnowledgeAccess\Enums\KnowledgeSourceStatus;
use App\Modules\Intelligence\KnowledgeAccess\Models\KnowledgeSource;
use App\Modules\Intelligence\KnowledgeAccess\Policies\KnowledgeSourcePolicy;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Registers a draft knowledge source for a workspace or the platform. */
final class CreateKnowledgeSource
{
    public function __construct(private KnowledgeSourcePolicy $policy, private AuditService $audit) {}

    /**
     * @param  array{workspace_id?: string|null, document_id: string, title: string, release: string, review_due_on?: string|null}  $input
     */
    public function handle(Request $request, array $input): KnowledgeSource
    {
        /** @var User $actor */
        $actor = $request->user();
        $workspaceId = $input['workspace_id'] ?? null;
        abort_unless($this->policy->write($actor, $workspaceId), 403);

        return DB::transaction(function () use ($request, $workspaceId, $input): KnowledgeSource {
            /** @var KnowledgeSource $source */
            $source = KnowledgeSource::query()->create([
                'workspace_id' => $workspaceId,
                'document_id' => $input['document_id'],
                'title' => $input['title'],
                'release' => $input['release'],
                'review_due_on' => $input['review_due_on'] ?? null,
                'status' => KnowledgeSourceStatus::Draft->value,
            ]);
            $this->audit->record($request, 'ai.knowledge.create', 'knowledge_source', $source->id, workspaceId: $workspaceId);

            return $source;
        });
    }
}
