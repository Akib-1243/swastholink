<?php

declare(strict_types=1);

namespace App\Modules\Finance\Billing\Controllers;

use App\Modules\Finance\Billing\Models\BillingAccount;
use App\Modules\Finance\Billing\Resources\BillingAccountResource;
use App\Modules\Finance\Billing\Services\BillingService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The billing accounts of the signed-in patient, and nothing else. */
final class BillingAccountController
{
    public function index(Request $request, BillingService $service): JsonResponse
    {
        $page = $service->paginate($request->user(), Page::size($request));

        return Page::response($request, $page, BillingAccountResource::class);
    }

    public function show(Request $request, BillingService $service, string $id): JsonResponse
    {
        $account = $service->find($request->user(), $id);

        return response()->json((new BillingAccountResource($account))->resolve($request));
    }

    public function store(Request $request, BillingService $service, AuditService $audit): JsonResponse
    {
        $data = $request->validate([
            'patientId' => ['nullable', 'uuid', Rule::exists('patients', 'id')],
            'workspaceId' => ['nullable', 'uuid', Rule::exists('workspaces', 'id')],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        $patient = $service->ownPatient($request->user());

        $account = BillingAccount::query()->firstOrCreate([
            'patient_id' => $patient->id,
            'workspace_id' => $data['workspaceId'] ?? null,
        ], [
            'currency' => strtoupper($data['currency'] ?? 'BDT'),
        ]);

        $audit->record($request, 'billing_account.create', 'billing_account', $account->id);

        return response()->json((new BillingAccountResource($account))->resolve($request), 201);
    }
}
