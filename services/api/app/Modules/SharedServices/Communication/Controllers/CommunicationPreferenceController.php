<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Communication\Actions\CreateCommunicationPreference;
use App\Modules\SharedServices\Communication\Models\CommunicationPreference;
use App\Modules\SharedServices\Communication\Queries\CommunicationPreferenceQuery;
use App\Modules\SharedServices\Communication\Requests\StoreCommunicationPreferenceRequest;
use App\Modules\SharedServices\Communication\Resources\CommunicationPreferenceResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class CommunicationPreferenceController
{
    public function __construct(private CommunicationPreferenceQuery $preferences, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        return Page::response($request, $this->preferences->paginate($this->user($request), Page::size($request)), CommunicationPreferenceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->preferences->visibleTo($this->user($request))->findOrFail($id));
    }

    /** Replaces the earlier choice for the same category and channel. */
    public function store(StoreCommunicationPreferenceRequest $request, CreateCommunicationPreference $create): JsonResponse
    {
        $preference = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'communication_preference.update', 'communication_preference', $preference->id);

        return $this->respond($request, $preference, $preference->wasRecentlyCreated ? 201 : 200);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, CommunicationPreference $preference, int $status = 200): JsonResponse
    {
        return response()->json((new CommunicationPreferenceResource($preference))->resolve($request), $status);
    }
}
