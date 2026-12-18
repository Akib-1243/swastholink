<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Controllers;

use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use App\Modules\Intelligence\Conversations\Enums\AiConversationStatus;
use App\Modules\Intelligence\Conversations\Models\AiConversation;
use App\Modules\Intelligence\Conversations\Policies\AiConversationPolicy;
use App\Modules\Intelligence\Conversations\Queries\AiConversationQuery;
use App\Modules\Intelligence\Conversations\Resources\AiConversationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The conversations a person is having with the assistant.
 *
 * List, read and create keep the local synthetic contract. Archive uses the
 * separately approved conversation state-change contract (SL-API-1014).
 */
final class AiConversationController
{
    public function __construct(
        private AiConversationQuery $conversations,
        private AiConversationPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->index($request, 'assistant');
    }

    public function show(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->show($request, 'assistant');
    }

    public function store(Request $request, FictionalExamples $examples): JsonResponse
    {
        return $examples->create($request, 'assistant');
    }

    /** The conversation is finished and kept as part of the record. */
    public function archive(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $conversation = $this->find($request, $id);
        abort_unless($this->policy->archive($this->user($request), $conversation), 403, 'You may not archive this conversation.');

        $conversation->step($request->integer('version'), AiConversationStatus::Archived);
        $this->audit->record($request, 'ai.conversation.archive', 'ai_conversation', $conversation->id, workspaceId: $conversation->workspace_id);

        return $this->respond($request, $conversation);
    }

    private function find(Request $request, string $id): AiConversation
    {
        return $this->conversations->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, AiConversation $conversation, int $status = 200): JsonResponse
    {
        return response()->json((new AiConversationResource($conversation))->resolve($request), $status);
    }
}
