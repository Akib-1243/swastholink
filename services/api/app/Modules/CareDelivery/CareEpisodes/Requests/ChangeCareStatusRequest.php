<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Requests;

class ChangeCareStatusRequest extends CareRecordRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return ['version' => ['required', 'integer', 'min:1']];
    }
}
