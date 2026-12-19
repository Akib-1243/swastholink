<?php

declare(strict_types=1);

namespace App\Modules\Finance\Receivables\Controllers;

use App\Modules\Finance\Billing\Services\FinanceStaffAccess;
use App\Modules\Finance\Receivables\Actions\CreateReceivable;
use App\Modules\Finance\Receivables\Requests\StoreReceivableRequest;
use App\Modules\Finance\Receivables\Resources\ReceivableResource;
use App\Modules\Finance\Receivables\Services\ReceivablesService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The money the signed-in patient owes, read from their own invoices.
 *
 * The receivable is not a stored record: a debt arises from issuing an
 * invoice, which the invoicing module serves. Recording a receivable sets the
 * date an issued invoice is due by.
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

    /** A manager of the workspace records when an issued invoice is due. */
    public function store(StoreReceivableRequest $request, CreateReceivable $create, FinanceStaffAccess $staff, AuditService $audit): JsonResponse
    {
        $invoice = $create->handle($request->user(), $request->validated('invoiceId'), $request->validated('dueAt'), $request->integer('version'));
        $audit->record($request, 'receivable.create', 'invoice', $invoice->id, workspaceId: $staff->workspaceOf($invoice));

        return response()->json((new ReceivableResource($invoice))->resolve($request), 201);
    }
}
