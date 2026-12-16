<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DiagnosticOrderController
{
    private function readable(ProviderCare $care): Builder
    {
        return $care->owned('diagnostic_orders')->whereIn('patient_id', $care->orderPatients('read'));
    }

    public function index(Request $request, ProviderCare $care, ?string $id = null): JsonResponse
    {
        $patient = $request->validate(['patientId' => 'sometimes|uuid'])['patientId'] ?? null;

        return $care->respond($this->readable($care)->when($patient, fn ($q, $value) => $q->where('patient_id', $value))->latest(), $id);
    }

    public function store(Request $request, ProviderCare $care): JsonResponse
    {
        $data = $request->validate(['patientId' => 'required|uuid', 'testName' => 'required|string|max:255']);
        $patient = $data['patientId'];
        abort_unless($care->orderPatients('write')->where('patient_id', $patient)->exists()
            && $care->orderPatients('read')->where('patient_id', $patient)->exists(), 403);
        Patient::query()->whereKey($patient)->lockForUpdate()->firstOrFail();
        $fields = ['patient_id' => $patient, 'test_name' => $data['testName']];
        abort_if($this->readable($care)->where($fields)->where('status', 'ordered')->exists(), 409);
        $id = $care->create('diagnostic_orders', $fields);

        return $care->respond($this->readable($care), $id, 201);
    }

    public function cancel(ProviderCare $care, string $id): JsonResponse
    {
        $row = $this->readable($care)->whereIn('patient_id', $care->orderPatients('write'))->where('id', $id)->firstOrFail();
        abort_unless($row->status === 'ordered', 409);
        $care->change('diagnostic_orders', $id, ['status' => 'cancelled']);

        return $care->respond($this->readable($care), $id);
    }
}
