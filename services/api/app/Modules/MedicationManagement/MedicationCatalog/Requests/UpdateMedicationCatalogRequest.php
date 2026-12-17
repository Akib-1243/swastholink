<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Requests;

/** The code names the medicine, so it never changes. Retire the entry and add another instead. */
final class UpdateMedicationCatalogRequest extends StoreMedicationCatalogRequest
{
    public function rules(): array
    {
        return ['version' => ['required', 'integer', 'min:1'], 'codeSystem' => ['missing'], 'code' => ['missing'], ...$this->details('sometimes')];
    }
}
