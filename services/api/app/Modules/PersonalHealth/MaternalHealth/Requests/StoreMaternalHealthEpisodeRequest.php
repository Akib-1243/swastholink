<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Requests;

use App\Modules\CareDelivery\CareEpisodes\Requests\CareRecordRequest;

final class StoreMaternalHealthEpisodeRequest extends CareRecordRequest
{
    public function rules(): array
    {
        $today = now('Asia/Dhaka')->toDateString();

        return [
            'patientId' => ['required', 'uuid'],
            'workspaceId' => ['required', 'uuid'],
            'leadProfessionalId' => ['sometimes', 'nullable', 'uuid'],
            'startedOn' => ['required', 'date_format:Y-m-d', "before_or_equal:{$today}", 'after:-1 year'],
            'lastMenstrualOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', "before_or_equal:{$today}", 'after:-1 year'],
            // The clinician decides the date. The server calculates nothing.
            'estimatedDueOn' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after:lastMenstrualOn', 'after:startedOn', 'before:+1 year'],
        ];
    }
}
