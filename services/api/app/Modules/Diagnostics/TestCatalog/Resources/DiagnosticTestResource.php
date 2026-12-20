<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Resources;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin DiagnosticTest
 */
final class DiagnosticTestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DiagnosticTest $test */
        $test = $this->resource;

        return [
            'id' => $test->id,
            'code' => $test->code,
            'name' => $test->name,
            'slug' => $test->slug,
            'specimenType' => $test->specimen_type,
            'loincCode' => $test->loinc_code,
            'isImaging' => (bool) $test->is_imaging,
            'preparation' => $test->preparation_text,
            'status' => $test->status,
            'version' => $test->version,
        ];
    }
}
