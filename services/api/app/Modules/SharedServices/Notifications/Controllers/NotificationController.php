<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Notifications\Models\Notification;
use App\Modules\SharedServices\Notifications\Resources\NotificationResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The notifications of the signed-in account, and nothing else. */
final class NotificationController
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['unread' => 'sometimes|boolean']);
        $query = Notification::query()->where('user_id', $request->user()->getKey())
            ->when($request->boolean('unread'), fn ($q) => $q->whereNull('read_at'))
            ->orderByDesc('created_at')->orderBy('id');

        $page = $query->paginate(Page::size($request));

        return Page::response($request, $page, NotificationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $notification = $this->own($request, $id);

        return response()->json((new NotificationResource($notification))->resolve($request));
    }

    public function read(Request $request, AuditService $audit, string $id): JsonResponse
    {
        $notification = $this->own($request, $id);
        if ($notification->read_at === null) {
            $notification->forceFill(['read_at' => now()])->save();
            $audit->record($request, 'notification.read', 'notification', $notification->id);
        }

        return response()->json((new NotificationResource($notification->refresh()))->resolve($request));
    }

    /** A notification belongs to exactly one account. */
    private function own(Request $request, string $id): Notification
    {
        return Notification::query()
            ->where('user_id', $request->user()->getKey())
            ->findOrFail($id);
    }
}
