<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreCareTransitionRequest extends CareRecordRequest
{
    public function rules(): array
    {
        return ['episodeId' => ['required', 'uuid'], 'toWorkspaceId' => ['required', 'uuid']];
    }
}
