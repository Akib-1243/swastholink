<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Requests;

use App\Modules\Privacy\ConsentManagement\Requests\GrantConsentRequest;

/** The same fields as giving consent. Only the patient can use it; a provider asks through ConsentManagement. */
final class StoreAccessGrantRequest extends GrantConsentRequest
{
    public function authorize(): bool
    {
        return parent::authorize() && $this->fromPatient();
    }
}
