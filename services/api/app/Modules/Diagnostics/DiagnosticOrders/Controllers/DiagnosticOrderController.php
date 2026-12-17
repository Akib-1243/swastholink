<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\Diagnostics\DiagnosticOrders\Actions\CreateDiagnosticOrder;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderStatus;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrder;
use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticOrderQuery;
use App\Modules\Diagnostics\DiagnosticOrders\Requests\StoreDiagnosticOrderRequest;
use App\Modules\Diagnostics\DiagnosticOrders\Resources\DiagnosticOrderResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DiagnosticOrderController
{
    public function __construct(private DiagnosticOrderQuery $orders) {}

    public function index(Request $request, ProviderCare $care): JsonResponse
    {
        $filters = $request->validate([
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(DiagnosticOrderStatus::class)],
        ]);
        $page = $this->orders->readable($care)
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest()->orderBy('id')->paginate(Page::size($request));
        foreach ($page->items() as $order) {
            $care->log($order->id);
        }

        return Page::response($request, $page, DiagnosticOrderResource::class);
    }

    public function show(Request $request, ProviderCare $care, string $id): JsonResponse
    {
        $order = $this->orders->readable($care)->findOrFail($id);
        $care->log($order->id);

        return $this->respond($request, $order);
    }

    public function store(StoreDiagnosticOrderRequest $request, ProviderCare $care, CreateDiagnosticOrder $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request, $care), 201);
    }

    public function cancel(ChangeCareStatusRequest $request, ProviderCare $care, ChangeCareStatus $change, string $id): JsonResponse
    {
        $order = $this->orders->writable($care)->findOrFail($id);
        abort_unless($order->workspace_id === $care->workspace && $order->professional_id === $care->professional, 403,
            'Only the professional who placed this order can cancel it.');
        $change->handle($order, $request->integer('version'), DiagnosticOrderStatus::Cancelled);
        $care->log($order->id, true);

        return $this->respond($request, $order);
    }

    private function respond(Request $request, DiagnosticOrder $order, int $status = 200): JsonResponse
    {
        return response()->json((new DiagnosticOrderResource($order))->resolve($request), $status);
    }
}
