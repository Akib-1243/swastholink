<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Shared\Http\Timestamp;

final class MakeStudyAvailableRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'performedAt' => ['sometimes', 'required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes']];
    }
}
