<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Enums\ContactMessageStatus;
use App\Modules\SharedServices\Support\Enums\ContactTopic;
use App\Modules\SharedServices\Support\Models\ContactMessage;
use App\Modules\SharedServices\Support\Policies\SupportTicketPolicy;
use App\Modules\SharedServices\Support\Requests\HandleContactMessageRequest;
use App\Modules\SharedServices\Support\Requests\StoreContactMessageRequest;
use App\Modules\SharedServices\Support\Resources\ContactMessageResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ContactMessageController
{
    public function __construct(private SupportTicketPolicy $policy, private AuditService $audit) {}

    /** Public. The answer tells nothing about what happens with the message. */
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        ContactMessage::query()->create($request->validated());

        return response()->json(['status' => 'accepted'], 202);
    }

    public function index(Request $request): JsonResponse
    {
        abort_unless($this->policy->staff($this->user($request)), 403);
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(ContactMessageStatus::class)],
            'topic' => ['sometimes', 'nullable', Rule::enum(ContactTopic::class)],
        ]);
        $query = ContactMessage::query()
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['topic'] ?? null, fn ($q, $topic) => $q->where('topic', $topic));

        return Page::response($request, $query->orderByDesc('created_at')->orderByDesc('id')->paginate(Page::size($request)), ContactMessageResource::class);
    }

    public function handle(HandleContactMessageRequest $request, string $messageId): JsonResponse
    {
        abort_unless($this->policy->staff($this->user($request)), 403);
        $message = ContactMessage::query()->findOrFail($messageId);
        $message->step($request->integer('version'), ContactMessageStatus::from($request->string('status')->toString()));
        $this->audit->record($request, 'contact_message.handle', 'contact_message', $message->id);

        return response()->json((new ContactMessageResource($message))->resolve($request));
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
