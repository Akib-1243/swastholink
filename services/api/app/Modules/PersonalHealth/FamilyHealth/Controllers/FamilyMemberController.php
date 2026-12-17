<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use App\Modules\PersonalHealth\FamilyHealth\Requests\StoreFamilyMemberRequest;
use App\Modules\PersonalHealth\FamilyHealth\Resources\FamilyMemberResource;
use App\Modules\PersonalHealth\FamilyHealth\Services\FamilyMemberService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** A patient's own family members and emergency contacts. */
final class FamilyMemberController
{
    public function index(Request $request, FamilyMemberService $service): JsonResponse
    {
        $filters = $request->validate(['emergency' => 'sometimes|boolean']);
        $page = $service->paginate($request->user(), Page::size($request), $request->boolean('emergency'));

        return Page::response($request, $page, FamilyMemberResource::class);
    }

    public function show(Request $request, FamilyMemberService $service, string $id): JsonResponse
    {
        $member = $service->find($request->user(), $id);

        return response()->json((new FamilyMemberResource($member))->resolve($request));
    }

    public function store(StoreFamilyMemberRequest $request, FamilyMemberService $service, AuditService $audit): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $data = $request->validated();

        $member = FamilyMember::query()->create([
            'patient_id' => $patient->id,
            'display_name' => $data['displayName'],
            'relationship_type' => $data['relationshipType'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'is_emergency_contact' => $data['isEmergencyContact'] ?? false,
            'is_emergency_primary' => $data['isEmergencyPrimary'] ?? false,
            'notes' => $data['notes'] ?? null,
        ]);

        $audit->record($request, 'family_member.create', 'family_member', $member->id);

        return response()->json((new FamilyMemberResource($member))->resolve($request), 201);
    }

    public function revoke(Request $request, FamilyMemberService $service, AuditService $audit, string $id): JsonResponse
    {
        $member = $service->find($request->user(), $id);
        $member->forceFill(['revoked_at' => now(), 'version' => $member->version + 1])->save();
        $audit->record($request, 'family_member.revoke', 'family_member', $member->id);

        return response()->json((new FamilyMemberResource($member->refresh()))->resolve($request));
    }
}
