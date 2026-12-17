<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Controllers;

use App\Modules\Finance\Receivables\Resources\ReceivableResource;
use App\Modules\Finance\Receivables\Services\ReceivablesService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The money the signed-in patient owes, read from their own invoices.
 *
 * The receivable is not a stored record, so there is nothing to create, edit
 * or delete here. A new debt arises from issuing an invoice, which the
 * invoicing module already serves.
 */
final class ReceivablesController
{
    public function index(Request $request, ReceivablesService $service): JsonResponse
    {
        $page = $service->paginate($request->user(), Page::size($request));

        return Page::response($request, $page, ReceivableResource::class);
    }

    public function show(Request $request, ReceivablesService $service, string $id): JsonResponse
    {
        $invoice = $service->find($request->user(), $id);

        return response()->json((new ReceivableResource($invoice))->resolve($request));
    }
}
