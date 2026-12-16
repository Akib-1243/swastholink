<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Controllers;

use App\Modules\Privacy\PrivacyPreferences\Actions\CreatePrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Actions\UpdatePrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Queries\PrivacyPreferenceQuery;
use App\Modules\Privacy\PrivacyPreferences\Requests\StorePrivacyPreferenceRequest;
use App\Modules\Privacy\PrivacyPreferences\Requests\UpdatePrivacyPreferenceRequest;
use App\Modules\Privacy\PrivacyPreferences\Resources\PrivacyPreferenceResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PrivacyPreferenceController
{
    public function __construct(private PrivacyPreferenceQuery $preferences) {}

    public function index(Request $request): JsonResponse
    {
        return Page::response($request, $this->preferences->paginate($request->user(), Page::size($request)), PrivacyPreferenceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->preferences->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StorePrivacyPreferenceRequest $request, CreatePrivacyPreference $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdatePrivacyPreferenceRequest $request, string $id, UpdatePrivacyPreference $update): JsonResponse
    {
        $preference = $this->preferences->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $preference);

        return $this->respond($request, $preference);
    }

    private function respond(Request $request, PrivacyPreference $preference, int $status = 200): JsonResponse
    {
        return response()->json((new PrivacyPreferenceResource($preference))->resolve($request), $status);
    }
}
