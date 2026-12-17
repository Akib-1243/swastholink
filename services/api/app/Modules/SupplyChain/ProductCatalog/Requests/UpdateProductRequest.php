<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Requests;

/** The code names the product and the workspace owns it, so neither ever changes. */
final class UpdateProductRequest extends StoreProductRequest
{
    /** The controller decides, because the product knows its workspace. */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return ['version' => ['required', 'integer', 'min:1'], 'workspaceId' => ['missing'], 'code' => ['missing'], ...$this->details('sometimes')];
    }
}
