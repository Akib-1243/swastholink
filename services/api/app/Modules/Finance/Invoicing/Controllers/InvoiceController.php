<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Controllers;

use App\Modules\Finance\Billing\Services\FinanceStaffAccess;
use App\Modules\Finance\Invoicing\Models\Invoice;
use App\Modules\Finance\Invoicing\Models\InvoiceItem;
use App\Modules\Finance\Invoicing\Resources\InvoiceResource;
use App\Modules\Finance\Invoicing\Services\InvoicingService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The invoices on the signed-in patient's own billing accounts. */
final class InvoiceController
{
    public function index(Request $request, InvoicingService $service): JsonResponse
    {
        $page = $service->paginate($request->user(), Page::size($request));

        return Page::response($request, $page, InvoiceResource::class);
    }

    public function show(Request $request, InvoicingService $service, string $id): JsonResponse
    {
        $invoice = $service->find($request->user(), $id);

        return response()->json((new InvoiceResource($invoice))->resolve($request));
    }

    public function store(Request $request, InvoicingService $service): JsonResponse
    {
        $data = $request->validate([
            'billingAccountId' => ['required', 'uuid', Rule::exists('billing_accounts', 'id')],
            'invoiceNumber' => ['required', 'string', 'max:64'],
            'currency' => ['nullable', 'string', 'size:3'],
            'totalMinor' => ['required', 'integer', 'min:0'],
            'issuedAt' => ['required', 'date'],
            'dueAt' => ['nullable', 'date'],
            'items' => ['sometimes', 'array', 'max:50'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unitPriceMinor' => ['required', 'integer', 'min:0'],
        ]);

        abort_unless(
            $service->accountIdsFor($request->user())->contains($data['billingAccountId']),
            404
        );

        $invoice = Invoice::query()->create([
            'billing_account_id' => $data['billingAccountId'],
            'invoice_number' => $data['invoiceNumber'],
            'currency' => strtoupper($data['currency'] ?? 'BDT'),
            'total_minor' => $data['totalMinor'],
            'status' => 'issued',
            'issued_at' => $data['issuedAt'],
            'due_at' => $data['dueAt'] ?? null,
        ]);

        foreach ($data['items'] ?? [] as $item) {
            $total = $item['quantity'] * $item['unitPriceMinor'];
            InvoiceItem::query()->create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price_minor' => $item['unitPriceMinor'],
                'total_minor' => $total,
            ]);
        }

        return response()->json((new InvoiceResource($invoice->refresh()))->resolve($request), 201);
    }

    /** A manager issues a draft invoice, which the patient then owes. */
    public function issue(ChangeStatusRequest $request, FinanceStaffAccess $staff, AuditService $audit, string $id): JsonResponse
    {
        $invoice = $staff->invoice($request->user(), $id);
        abort_unless($invoice->status === 'draft', 409, 'Only a draft invoice can be issued.');
        abort_if($invoice->total_minor < 0, 422, 'An invoice cannot total less than zero.');
        $invoice->changeAtVersion($request->integer('version'), ['status' => 'issued', 'issued_at' => now()]);
        $audit->record($request, 'invoice.issue', 'invoice', $invoice->id, workspaceId: $staff->workspaceOf($invoice));

        return response()->json((new InvoiceResource($invoice->refresh()))->resolve($request));
    }

    /** A manager voids an invoice nobody has paid anything towards. A paid amount is refunded instead. */
    public function void(ChangeStatusRequest $request, FinanceStaffAccess $staff, AuditService $audit, string $id): JsonResponse
    {
        $invoice = $staff->invoice($request->user(), $id);
        abort_unless(in_array($invoice->status, ['draft', 'issued'], true), 409, 'Only a draft or issued invoice can be voided.');
        abort_if($invoice->amount_paid_minor > 0, 409, 'Part of this invoice is paid. Refund it instead of voiding it.');
        $invoice->changeAtVersion($request->integer('version'), ['status' => 'voided', 'voided_at' => now()]);
        $audit->record($request, 'invoice.void', 'invoice', $invoice->id, workspaceId: $staff->workspaceOf($invoice));

        return response()->json((new InvoiceResource($invoice->refresh()))->resolve($request));
    }
}
