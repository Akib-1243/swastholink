<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Actions;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Offerings\Services\OfferingRules;
use App\Modules\Platform\Identity\Models\User;

/** Changes an offering. Publishing needs a price, a length and a way to deliver it. */
final class UpdateOffering
{
    public function __construct(private OfferingRules $rules) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(ServiceOffering $offering, array $input, User $actor): ServiceOffering
    {
        $this->rules->assertManages($actor, $offering->workspace_id);
        $changes = $this->rules->columns($input);
        $this->rules->assertPlace($changes, $offering->workspace_id);
        if (array_key_exists('publicationStatus', $input)) {
            $changes['publication_status'] = $input['publicationStatus'];
        }
        $after = array_merge($offering->only(['price_minor', 'currency', 'duration_minutes', 'delivery', 'publication_status']), $changes);
        abort_if(($after['price_minor'] === null) !== ($after['currency'] === null), 422, 'A price needs its currency, and a currency needs a price.');
        abort_if($after['publication_status'] === 'published' && ($after['price_minor'] === null || $after['duration_minutes'] === null || $after['delivery'] === null),
            422, 'Set the price, length and delivery before publishing.');
        $offering->changeAtVersion((int) $input['version'], $changes);

        return $offering->refresh();
    }
}
