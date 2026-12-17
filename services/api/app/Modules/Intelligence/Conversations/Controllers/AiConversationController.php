<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Controllers;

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
 * Only the owner-approved state changes are served here (SL-API-1014). The
 * list, read and create surfaces are still under contract review, so they keep
 * the routes they already have.
 */
final class AiConversationController
{
    public function __construct(
        private AiConversationQuery $conversations,
        private AiConversationPolicy $policy,
        private AuditService $audit,
    ) {}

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
