<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Actions\CreateMessageThread;
use App\Modules\SharedServices\Messaging\Actions\LeaveMessageThread;
use App\Modules\SharedServices\Messaging\Actions\ReadMessages;
use App\Modules\SharedServices\Messaging\Actions\SendMessage;
use App\Modules\SharedServices\Messaging\Enums\ThreadStatus;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Modules\SharedServices\Messaging\Queries\MessageThreadQuery;
use App\Modules\SharedServices\Messaging\Requests\StoreMessageRequest;
use App\Modules\SharedServices\Messaging\Requests\StoreMessageThreadRequest;
use App\Modules\SharedServices\Messaging\Resources\MessageResource;
use App\Modules\SharedServices\Messaging\Resources\MessageThreadResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class MessageThreadController
{
    public function __construct(private MessageThreadQuery $threads, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ThreadStatus::class)],
        ]);

        return Page::response($request, $this->threads->paginate($this->user($request), $filters, Page::size($request)), MessageThreadResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreMessageThreadRequest $request, CreateMessageThread $create): JsonResponse
    {
        $thread = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'message_thread.create', 'message_thread', $thread->id, workspaceId: $thread->workspace_id);

        return $this->respond($request, $this->find($request, $thread->id), 201);
    }

    public function messages(Request $request, string $id, ReadMessages $read): JsonResponse
    {
        $thread = $this->find($request, $id);
        $page = $read->handle($thread, $this->user($request), Page::size($request));
        foreach ($page->items() as $message) {
            $message->setRelation('thread', $thread);
        }

        return Page::response($request, $page, MessageResource::class);
    }

    public function send(StoreMessageRequest $request, string $id, SendMessage $send): JsonResponse
    {
        $thread = $this->find($request, $id);
        $message = $send->handle($thread, $this->user($request), $request->string('body')->toString());
        $message->setRelation('thread', $thread);
        $this->audit->record($request, 'message_thread.message', 'message_thread', $thread->id, workspaceId: $thread->workspace_id);

        return response()->json((new MessageResource($message))->resolve($request), 201);
    }

    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $thread = $this->find($request, $id);
        $thread->step($request->integer('version'), ThreadStatus::Closed);
        $this->audit->record($request, 'message_thread.close', 'message_thread', $thread->id, workspaceId: $thread->workspace_id);

        return $this->respond($request, $this->find($request, $id));
    }

    public function leave(ChangeStatusRequest $request, string $id, LeaveMessageThread $leave): JsonResponse
    {
        $thread = $this->find($request, $id);
        $leave->handle($thread, $this->user($request), $request->integer('version'));
        $this->audit->record($request, 'message_thread.leave', 'message_thread', $thread->id, workspaceId: $thread->workspace_id);

        return $this->respond($request, $thread->load('participants.user.professional'));
    }

    private function find(Request $request, string $id): MessageThread
    {
        return $this->threads->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, MessageThread $thread, int $status = 200): JsonResponse
    {
        return response()->json((new MessageThreadResource($thread))->resolve($request), $status);
    }
}
