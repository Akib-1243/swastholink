<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Actions;

use App\Modules\Intelligence\Conversations\Enums\AiConversationStatus;
use App\Modules\Intelligence\Conversations\Models\AiConversation;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Starts one bounded conversation owned by the person who asked. */
final class CreateAiConversation
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  array{title?: string|null, workspace_id?: string|null}  $input
     */
    public function handle(Request $request, array $input): AiConversation
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403);

        return DB::transaction(function () use ($request, $actor, $input): AiConversation {
            $patientId = $actor->patient()->where('status', 'active')->value('id');
            /** @var AiConversation $conversation */
            $conversation = AiConversation::query()->create([
                'owner_id' => $actor->id,
                'patient_id' => is_string($patientId) ? $patientId : null,
                'workspace_id' => $input['workspace_id'] ?? null,
                'title' => $input['title'] ?? null,
                'status' => AiConversationStatus::Active->value,
                'expires_at' => now()->addHours(24),
            ]);
            $this->audit->record($request, 'ai.conversation.create', 'ai_conversation', $conversation->id, workspaceId: $conversation->workspace_id);

            return $conversation;
        });
    }
}
