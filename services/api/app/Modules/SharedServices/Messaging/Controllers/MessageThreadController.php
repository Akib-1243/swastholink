<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Messaging\Models\Message;
use App\Modules\SharedServices\Messaging\Models\MessageParticipant;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Modules\SharedServices\Messaging\Requests\StoreMessageRequest;
use App\Modules\SharedServices\Messaging\Requests\StoreMessageThreadRequest;
use App\Modules\SharedServices\Messaging\Resources\MessageResource;
use App\Modules\SharedServices\Messaging\Resources\MessageThreadResource;
use App\Modules\SharedServices\Messaging\Services\MessagingService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The message threads of the signed-in account, and nothing else. */
final class MessageThreadController
{
    public function index(Request $request, MessagingService $service): JsonResponse
    {
        $page = $service->paginateThreads($request->user(), Page::size($request));

        return Page::response($request, $page, MessageThreadResource::class);
    }

    public function show(Request $request, MessagingService $service, string $id): JsonResponse
    {
        $thread = $service->findThread($request->user(), $id);
        $messages = $service->paginateMessages($request->user(), $thread, Page::size($request));

        return response()->json([
            'thread' => (new MessageThreadResource($thread))->resolve($request),
            'participants' => $service->otherParticipants($thread, $request->user())
                ->map(fn ($user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                ])->values()->all(),
            'messages' => MessageResource::collection($messages->items())->resolve($request),
            'unreadCount' => $service->unreadCount($request->user(), $thread),
            'meta' => [
                'page' => $messages->currentPage(),
                'perPage' => $messages->perPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    public function store(StoreMessageThreadRequest $request, MessagingService $service, AuditService $audit): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $thread = MessageThread::query()->create([
            'patient_id' => $data['patientId'] ?? null,
            'workspace_id' => $data['workspaceId'] ?? null,
            'subject' => $data['subject'],
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        MessageParticipant::query()->create([
            'message_thread_id' => $thread->id,
            'user_id' => $user->getKey(),
            'last_read_at' => now(),
        ]);

        Message::query()->create([
            'message_thread_id' => $thread->id,
            'sender_user_id' => $user->getKey(),
            'body' => $data['body'],
            'sent_at' => now(),
        ]);

        $audit->record($request, 'message_thread.create', 'message_thread', $thread->id);

        return response()->json((new MessageThreadResource($thread->refresh()))->resolve($request), 201);
    }

    public function reply(StoreMessageRequest $request, MessagingService $service, AuditService $audit, string $id): JsonResponse
    {
        $thread = $service->findThread($request->user(), $id);
        $data = $request->validated();

        $message = Message::query()->create([
            'message_thread_id' => $thread->id,
            'sender_user_id' => $request->user()->getKey(),
            'body' => $data['body'],
            'sent_at' => now(),
        ]);

        $thread->forceFill(['last_message_at' => $message->sent_at])->save();
        $service->markRead($request->user(), $thread);
        $audit->record($request, 'message.create', 'message', $message->id);

        return response()->json((new MessageResource($message))->resolve($request), 201);
    }
}
