<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Shared\Http\Timestamp;

final class CollectSpecimenRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'collectedAt' => ['sometimes', 'required', ...Timestamp::RULES, 'after:-30 days', 'before_or_equal:+5 minutes']];
    }
}
