<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Actions;

use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\Imaging\Models\ImagingStudy;
use App\Modules\Diagnostics\Imaging\Requests\StoreImagingStudyRequest;
use App\Modules\Platform\Identity\Models\User;
use Ramsey\Uuid\Uuid;

/** Call inside a transaction. */
final class CreateImagingStudy
{
    public function __construct(private DiagnosticOrderAccess $orders) {}

    public function handle(StoreImagingStudyRequest $request, User $user): ImagingStudy
    {
        $item = $this->orders->lockItem($user, $request->string('orderItemId')->toString());

        return ImagingStudy::query()->create([
            'order_item_id' => $item->id,
            'study_uid' => $request->validated('studyUid') ?? $this->newUid(),
            'modality' => $request->validated('modality'),
            'body_site' => $request->validated('bodySite'),
        ]);
    }

    /** DICOM lets anyone make a number under 2.25 from a UUID. */
    private function newUid(): string
    {
        return '2.25.'.Uuid::uuid4()->getInteger()->toString();
    }
}
