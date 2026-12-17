<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Controllers;

use App\Modules\Finance\Payments\Resources\PaymentResource;
use App\Modules\Finance\Payments\Services\PaymentsService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The payments of the signed-in patient, and nothing else. */
final class PaymentController
{
    public function index(Request $request, PaymentsService $service): JsonResponse
    {
        $page = $service->paginate($request->user(), Page::size($request));

        return Page::response($request, $page, PaymentResource::class);
    }

    public function show(Request $request, PaymentsService $service, string $id): JsonResponse
    {
        $payment = $service->find($request->user(), $id);

        return response()->json((new PaymentResource($payment))->resolve($request));
    }

    public function createIntent(Request $request, PaymentsService $service, AuditService $audit): JsonResponse
    {
        $data = $request->validate([
            'invoiceId' => ['required', 'uuid'],
            'providerReference' => ['nullable', 'string', 'max:128'],
            'idempotencyKey' => ['nullable', 'string', 'max:128'],
            'amountMinor' => ['required', 'integer', 'min:1'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        ['payment' => $payment] = $service->createIntent($request->user(), $data);

        $audit->record($request, 'payment_intent.create', 'payment_intent', $payment->id);

        return response()->json((new PaymentResource($payment->refresh()))->resolve($request), 201);
    }
}
