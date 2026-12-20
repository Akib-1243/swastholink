<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A catalog test with what reviewed providers offer for it.
 *
 * @mixin DiagnosticTest
 */
final class PublicTestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var DiagnosticTest $test */
        $test = $this->resource;
        /** @var list<array{price: ?array{amount: string, currency: string}, turnaroundHours: ?int, homeCollection: bool}> $offerings */
        $offerings = $test->getAttribute('public_offerings') ?? [];
        $offered = collect($offerings);

        return [
            'id' => $test->id,
            'name' => $test->name,
            'slug' => $test->slug,
            'specimenType' => $test->specimen_type,
            'isImaging' => (bool) $test->is_imaging,
            // The catalog's general advice; each offering may add its own.
            'preparation' => $test->preparation_text,
            // Offerings are cheapest first, so the first price is the lowest.
            'priceFrom' => $offered->pluck('price')->filter()->first(),
            'fastestTurnaroundHours' => $offered->pluck('turnaroundHours')->filter()->min(),
            'homeCollection' => $offered->contains(fn (array $offering): bool => $offering['homeCollection']),
            'offerings' => $offerings,
        ];
    }
}
