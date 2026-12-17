<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Actions;

use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Diagnostics\SpecimenManagement\Requests\StoreSpecimenRequest;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateSpecimen
{
    public function __construct(private DiagnosticOrderAccess $orders) {}

    public function handle(StoreSpecimenRequest $request, User $user): Specimen
    {
        $item = $this->orders->lockItem($user, $request->string('orderItemId')->toString());
        $type = $request->validated('specimenType') ?? $item->test->specimen_type
            ?? throw ValidationException::withMessages(['specimenType' => ['The test does not say which sample it needs. Enter it.']]);

        return Specimen::query()->create([
            'order_item_id' => $item->id,
            'workspace_id' => $item->order->performing_workspace_id,
            'accession_number' => now('Asia/Dhaka')->format('ymd').'-'.Str::upper(Str::random(8)),
            'specimen_type' => $type,
        ]);
    }
}
