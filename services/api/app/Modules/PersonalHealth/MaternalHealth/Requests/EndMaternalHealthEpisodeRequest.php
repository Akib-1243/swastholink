<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;

final class EndMaternalHealthEpisodeRequest extends ChangeCareStatusRequest
{
    public function rules(): array
    {
        $today = now('Asia/Dhaka')->toDateString();

        return [
            ...parent::rules(),
            'outcomeCode' => ['required', ...self::CODE],
            // Today when it is left out.
            'endedOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', "before_or_equal:{$today}"],
        ];
    }
}
