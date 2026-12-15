<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\ConsentManagement\Actions\DenyConsent;
use App\Modules\Privacy\ConsentManagement\Actions\GrantConsent;
use App\Modules\Privacy\ConsentManagement\Actions\RequestConsent;
use App\Modules\Privacy\ConsentManagement\Actions\RevokeConsent;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Queries\ConsentQuery;
use App\Modules\Privacy\ConsentManagement\Requests\GrantConsentRequest;
use App\Modules\Privacy\ConsentManagement\Resources\ConsentResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ConsentController
{
    public function __construct(private ConsentQuery $consents, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(ConsentStatus::class)],
        ]);

        return Page::response($request, $this->consents->paginate($request->user(), $filters, Page::size($request)), ConsentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(GrantConsentRequest $request, GrantConsent $grant, RequestConsent $ask): JsonResponse
    {
        if ($request->fromPatient()) {
            $consent = $grant->handle($request);
            $this->audit->record($request, 'consent.grant', 'consent', $consent->id, workspaceId: $consent->recipient_workspace_id);
        } else {
            $consent = $ask->handle($request);
            $this->audit->record($request, 'consent.request', 'consent', $consent->id, workspaceId: $consent->recipient_workspace_id);
        }

        return $this->respond($request, $this->find($request, $consent->id), 201);
    }

    public function deny(Request $request, string $id, DenyConsent $action): JsonResponse
    {
        $consent = $this->find($request, $id);
        $action->handle($request->user(), $consent);
        $this->audit->record($request, 'consent.deny', 'consent', $id, workspaceId: $consent->recipient_workspace_id);

        return $this->respond($request, $consent);
    }

    public function revoke(Request $request, string $id, RevokeConsent $action): JsonResponse
    {
        $consent = $this->find($request, $id);
        $action->handle($request->user(), $consent);
        $this->audit->record($request, 'consent.revoke', 'consent', $id, workspaceId: $consent->recipient_workspace_id);

        return $this->respond($request, $consent);
    }

    private function find(Request $request, string $id): Consent
    {
        return $this->consents->visibleTo($request->user())->findOrFail($id);
    }

    private function respond(Request $request, Consent $consent, int $status = 200): JsonResponse
    {
        return response()->json((new ConsentResource($consent->load('events')))->resolve($request), $status);
    }
}
