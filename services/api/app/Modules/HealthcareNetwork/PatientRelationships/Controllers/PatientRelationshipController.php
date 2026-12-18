<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Controllers;

use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;
use App\Modules\PersonalHealth\FamilyHealth\Requests\StorePatientDelegateRequest;
use App\Modules\PersonalHealth\FamilyHealth\Resources\PatientDelegateResource;
use App\Modules\PersonalHealth\FamilyHealth\Services\FamilyMemberService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** The people a patient allows to act for them. */
final class PatientRelationshipController
{
    public function index(Request $request, FamilyMemberService $service): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $page = PatientDelegate::query()->with('familyMember')
            ->where('patient_id', $patient->id)->whereNull('revoked_at')
            ->orderBy('created_at')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $page, PatientDelegateResource::class);
    }

    public function show(Request $request, FamilyMemberService $service, string $id): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $delegate = PatientDelegate::query()->with('familyMember')
            ->where('patient_id', $patient->id)->whereNull('revoked_at')->findOrFail($id);

        return response()->json((new PatientDelegateResource($delegate))->resolve($request));
    }

    public function store(StorePatientDelegateRequest $request, FamilyMemberService $service, AuditService $audit): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $data = $request->validated();

        $member = FamilyMember::query()->where('patient_id', $patient->id)
            ->whereNull('revoked_at')->findOrFail($data['familyMemberId']);

        $delegate = PatientDelegate::query()->create([
            'patient_id' => $patient->id,
            'family_member_id' => $member->id,
            'delegate_user_id' => $data['delegateUserId'] ?? null,
            'relationship_type' => $data['relationshipType'],
            'valid_from' => Carbon::parse($data['validFrom'])->utc(),
            'valid_until' => isset($data['validUntil']) ? Carbon::parse($data['validUntil'])->utc() : null,
        ]);

        $audit->record($request, 'patient_delegate.create', 'patient_delegate', $delegate->id);

        return response()->json((new PatientDelegateResource($delegate->load('familyMember')))->resolve($request), 201);
    }

    public function revoke(Request $request, FamilyMemberService $service, AuditService $audit, string $id): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $delegate = PatientDelegate::query()->with('familyMember')
            ->where('patient_id', $patient->id)->whereNull('revoked_at')->findOrFail($id);

        $delegate->forceFill(['revoked_at' => now(), 'version' => $delegate->version + 1])->save();
        $audit->record($request, 'patient_delegate.revoke', 'patient_delegate', $delegate->id);

        return response()->json((new PatientDelegateResource($delegate->refresh()))->resolve($request));
    }
}
