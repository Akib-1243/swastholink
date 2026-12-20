<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AISettings\Policies;

use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use Illuminate\Http\Request;

/** Only a platform administrator with the ai.manage capability may change settings. */
final class AiSettingPolicy
{
    public function __construct(private AiGovernanceReviewPolicy $reviews) {}

    public function view(Request $request): void
    {
        $this->reviews->authorize($request);
    }

    public function manage(Request $request): void
    {
        $this->reviews->authorize($request);
    }
}
