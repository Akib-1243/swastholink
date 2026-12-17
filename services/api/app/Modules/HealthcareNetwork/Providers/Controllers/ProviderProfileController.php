<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Controllers;

use App\Modules\HealthcareNetwork\Providers\Actions\CreateProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Actions\UpdateProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Enums\PublicationStatus;
use App\Modules\HealthcareNetwork\Providers\Models\ProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Queries\ProviderProfileQuery;
use App\Modules\HealthcareNetwork\Providers\Requests\StoreProviderProfileRequest;
use App\Modules\HealthcareNetwork\Providers\Requests\UpdateProviderProfileRequest;
use App\Modules\HealthcareNetwork\Providers\Resources\ProviderProfileResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The public profile of a workspace. HealthcareOrganizations holds the reviewed profile of an organization. */
final class ProviderProfileController
{
    public function __construct(private ProviderProfileQuery $profiles) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'publicationStatus' => ['sometimes', 'nullable', Rule::enum(PublicationStatus::class)],
        ]);

        return Page::response($request, $this->profiles->paginate($request->user(), $filters, Page::size($request)), ProviderProfileResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->profiles->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreProviderProfileRequest $request, CreateProviderProfile $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateProviderProfileRequest $request, string $id, UpdateProviderProfile $update): JsonResponse
    {
        $profile = $this->profiles->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $profile);

        return $this->respond($request, $profile);
    }

    private function respond(Request $request, ProviderProfile $profile, int $status = 200): JsonResponse
    {
        return response()->json((new ProviderProfileResource($profile))->resolve($request), $status);
    }
}
