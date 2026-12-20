<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Controllers;

use App\Modules\Interoperability\IntegrationGateway\Actions\ReplayInboundMessage;
use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Modules\Interoperability\IntegrationGateway\Policies\InboundMessagePolicy;
use App\Modules\Interoperability\IntegrationGateway\Queries\InboundMessageQuery;
use App\Modules\Interoperability\IntegrationGateway\Resources\InboundMessageResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The messages connected systems sent: list, read, replay a failed one (gap G-19). */
final class InboundMessageController
{
    public function __construct(
        private InboundMessageQuery $records,
        private InboundMessagePolicy $policy,
        private ReplayInboundMessage $replay,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, InboundMessageResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** Sends a failed message through the import again (gap G-19). */
    public function replay(Request $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $message = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $message), 403, 'You may not replay this message.');
        $message = $this->replay->handle($request, $message);
        $this->audit->record($request, 'inbound_message.replay', 'inbound_message', $message->id, workspaceId: $message->connection?->workspace_id);

        return $this->respond($request, $message->refresh());
    }

    private function find(Request $request, string $id): InboundMessage
    {
        return $this->records->visibleTo($this->user($request))->with(['connection.system', 'exchange'])->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, InboundMessage $message): JsonResponse
    {
        return response()->json((new InboundMessageResource($message->loadMissing(['connection.system', 'exchange'])))->resolve($request));
    }
}
