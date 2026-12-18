<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Notifications\Actions\MarkNotificationRead;
use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use App\Modules\SharedServices\Notifications\Models\Notification;
use App\Modules\SharedServices\Notifications\Queries\NotificationQuery;
use App\Modules\SharedServices\Notifications\Resources\NotificationResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class NotificationController
{
    public function __construct(private NotificationQuery $notifications) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'category' => ['sometimes', 'nullable', Rule::enum(NotificationCategory::class)],
            'status' => ['sometimes', 'nullable', 'in:unread,read'],
        ]);

        return Page::response($request, $this->notifications->paginate($request->user(), $filters, Page::size($request)), NotificationResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function read(Request $request, string $id, MarkNotificationRead $action, AuditService $audit): JsonResponse
    {
        $notification = $this->find($request, $id);
        if ($action->handle($request->user(), $notification)) {
            $audit->record($request, 'notification.read', 'notification', $notification->id);
        }

        return $this->respond($request, $notification);
    }

    private function find(Request $request, string $id): Notification
    {
        return $this->notifications->visibleTo($request->user())->findOrFail($id);
    }

    private function respond(Request $request, Notification $notification): JsonResponse
    {
        return response()->json((new NotificationResource($notification))->resolve($request));
    }
}
