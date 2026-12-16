<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Controllers;

use App\Modules\Privacy\AccessGrants\Actions\CreateAccessGrant;
use App\Modules\Privacy\AccessGrants\Actions\RevokeAccessGrant;
use App\Modules\Privacy\AccessGrants\Queries\AccessGrantQuery;
use App\Modules\Privacy\AccessGrants\Requests\StoreAccessGrantRequest;
use App\Modules\Privacy\AccessGrants\Resources\AccessGrantResource;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AccessGrantController
{
    public function __construct(private AccessGrantQuery $grants) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['patientId' => ['sometimes', 'nullable', 'uuid']]);

        return Page::response($request, $this->grants->paginate($request->user(), $filters, Page::size($request)), AccessGrantResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->grants->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreAccessGrantRequest $request, CreateAccessGrant $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function revoke(Request $request, string $id, RevokeAccessGrant $revoke): JsonResponse
    {
        $consent = $this->grants->visibleTo($request->user())->findOrFail($id);
        $revoke->handle($request, $request->user(), $consent);

        return $this->respond($request, $consent);
    }

    private function respond(Request $request, Consent $consent, int $status = 200): JsonResponse
    {
        $consent->load(['recipientUser.professional', 'recipientWorkspace', 'scopes']);

        return response()->json((new AccessGrantResource($consent))->resolve($request), $status);
    }
}
