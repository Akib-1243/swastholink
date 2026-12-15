<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Controllers;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions\CreateCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions\SubmitCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Requests\StoreCredentialRequest;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Resources\CredentialResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class CredentialController
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $status = $request->validate(['status' => ['sometimes', 'nullable', Rule::enum(CredentialStatus::class)]])['status'] ?? null;
        $credentials = $this->own($request->user())->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $credentials, CredentialResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->credential($request, $this->own($request->user())->findOrFail($id));
    }

    public function store(StoreCredentialRequest $request, CreateCredential $create): JsonResponse
    {
        /** @var array{issuer: string, credentialType: string, identifier: string, expiresOn?: string|null} $data */
        $data = $request->validated();
        $credential = $create->handle($request->user(), $data);
        $this->audit->record($request, 'credential.create', 'professional_credential', $credential->id);

        return $this->credential($request, $credential, 201);
    }

    public function submit(Request $request, string $id, SubmitCredential $submit): JsonResponse
    {
        $credential = $this->own($request->user())->findOrFail($id);
        $submit->handle($request, $request->user(), $credential);

        return $this->credential($request, $credential);
    }

    /**
     * @return Builder<ProfessionalCredential>
     */
    private function own(User $user): Builder
    {
        return ProfessionalCredential::query()->whereHas('professional', fn ($q) => $q->where('user_id', $user->id));
    }

    private function credential(Request $request, ProfessionalCredential $credential, int $status = 200): JsonResponse
    {
        return response()->json((new CredentialResource($credential))->resolve($request), $status);
    }
}
