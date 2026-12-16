<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class CareRecordRequest extends FormRequest
{
    protected const array CODE = ['string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/D'];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    abstract public function rules(): array;
}
