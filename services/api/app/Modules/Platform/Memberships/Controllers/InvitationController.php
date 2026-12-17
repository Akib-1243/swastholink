<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Controllers;

use App\Modules\Platform\Memberships\Actions\AcceptOrganizationInvitation;
use App\Modules\Platform\Memberships\Actions\InviteOrganizationMember;
use App\Modules\Platform\Memberships\Requests\InviteMemberRequest;
use App\Modules\Platform\Memberships\Resources\InvitationResource;
use App\Modules\Platform\Memberships\Resources\MembershipResource;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class InvitationController
{
    public function __construct(private InvitationService $invitations) {}

    public function index(Request $request): JsonResponse
    {
        $workspace = $request->validate(['workspaceId' => 'required|uuid'])['workspaceId'];
        $page = $this->invitations->paginateOpen($request->user(), $workspace,
            max(1, $request->integer('page', 1)), min(100, max(1, $request->integer('perPage', 20))));

        return response()->json([
            'data' => InvitationResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return response()->json((new InvitationResource($this->invitations->find($request->user(), $id)))->resolve($request));
    }

    /**
     * The invitations addressed to the signed-in account.
     *
     * The account sees only the invitations sent to its own address.
     */
    public function received(Request $request): JsonResponse
    {
        $page = $this->invitations->paginateReceived($request->user(),
            max(1, $request->integer('page', 1)), min(100, max(1, $request->integer('perPage', 20))));

        return response()->json([
            'data' => InvitationResource::collection($page->items())->resolve($request),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    public function issue(InviteMemberRequest $request, InviteOrganizationMember $invite): JsonResponse
    {
        $id = $invite->handle($request, $request->validated('workspaceId'), $request->validated('email'));

        return response()->json(['id' => $id, 'status' => 'accepted'], 202);
    }

    public function revoke(Request $request, string $id): Response
    {
        abort_unless(Str::isUuid($id), 404);
        $this->invitations->revoke($request, $id);

        return response()->noContent();
    }

    public function accept(Request $request, AcceptOrganizationInvitation $accept): JsonResponse
    {
        $token = $request->validate(['token' => 'required|string|size:64'])['token'];

        return response()->json((new MembershipResource($accept->handle($request, $token)))->resolve($request), 201);
    }
}
