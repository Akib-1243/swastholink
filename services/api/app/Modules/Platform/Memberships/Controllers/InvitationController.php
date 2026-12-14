<?php

declare(strict_types=1);

namespace App\Modules\Platform\Memberships\Controllers;

use App\Modules\Platform\Memberships\Resources\MembershipResource;
use App\Modules\Platform\Memberships\Services\InvitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

final class InvitationController
{
    public function __construct(private InvitationService $invitations) {}

    public function issue(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => 'required|string|email|max:254', 'workspaceId' => 'required|uuid']);
        $id = $this->invitations->issue($request, $data['workspaceId'], $data['email']);

        return response()->json(['id' => $id, 'status' => 'accepted'], 202);
    }

    public function revoke(Request $request, string $id): Response
    {
        abort_unless(Str::isUuid($id), 404);
        $this->invitations->revoke($request, $id);

        return response()->noContent();
    }

    public function accept(Request $request): JsonResponse
    {
        $token = $request->validate(['token' => 'required|string|size:64'])['token'];
        $member = $this->invitations->accept($request, $token);

        return response()->json((new MembershipResource($member))->resolve($request), 201);
    }
}
