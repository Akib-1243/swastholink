<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Resources;

use App\Modules\Platform\MasterData\Models\AdministrativeArea;
use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The same fields for both kinds. Only areas have a level and a parent. */
final class MasterDataEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MasterDataEntry|AdministrativeArea $entry */
        $entry = $this->resource;
        $area = $entry instanceof AdministrativeArea;

        return [
            'id' => $entry->id,
            'namespace' => $area ? AdministrativeArea::LIST : $entry->namespace,
            'code' => $entry->code,
            'display' => $area ? $entry->name_en : $entry->display,
            'displayBn' => $area ? $entry->name_bn : $entry->display_bn,
            'release' => $area ? $entry->source_version : $entry->release,
            'status' => $entry->status,
            'level' => $area ? $entry->level : null,
            'parentId' => $area ? $entry->parent_id : null,
        ];
    }
}
