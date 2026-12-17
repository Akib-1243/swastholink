<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Controllers;

use App\Modules\HealthcareNetwork\OrganizationTypes\Actions\CreateOrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Actions\UpdateOrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Models\OrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Queries\OrganizationTypeQuery;
use App\Modules\HealthcareNetwork\OrganizationTypes\Requests\StoreOrganizationTypeRequest;
use App\Modules\HealthcareNetwork\OrganizationTypes\Requests\UpdateOrganizationTypeRequest;
use App\Modules\HealthcareNetwork\OrganizationTypes\Resources\OrganizationTypeResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OrganizationTypeController
{
    public function __construct(private OrganizationTypeQuery $types) {}

    public function index(Request $request): JsonResponse
    {
        return Page::response($request, $this->types->paginate($request, $request->user()), OrganizationTypeResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->types->find($request->user(), $id));
    }

    public function store(StoreOrganizationTypeRequest $request, CreateOrganizationType $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateOrganizationTypeRequest $request, string $id, UpdateOrganizationType $update): JsonResponse
    {
        $type = $this->types->find($request->user(), $id);
        $update->handle($request, $type);

        return $this->respond($request, $type);
    }

    private function respond(Request $request, OrganizationType $type, int $status = 200): JsonResponse
    {
        return response()->json((new OrganizationTypeResource($type))->resolve($request), $status);
    }
}
