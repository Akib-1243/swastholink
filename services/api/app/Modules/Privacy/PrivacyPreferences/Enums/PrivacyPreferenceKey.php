<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Enums;

/**
 * The choices a person may make about their own data.
 *
 * The registry only says `preference_key (text)`. Free text would let a
 * caller invent a setting the server never reads, so the keys are fixed here
 * and the request validation uses this list.
 */
enum PrivacyPreferenceKey: string
{
    /** Let the platform use the person's data to improve the service. */
    case Analytics = 'analytics';

    /** Let the person's records be used for research. */
    case Research = 'research';

    /** Send the person product and service news. */
    case Marketing = 'marketing';

    /** Let a connected provider see the person's records without asking again. */
    case CareSharing = 'care_sharing';

    /** Let the person see the audit trail of their own account. */
    case ActivityVisibility = 'activity_visibility';

    /** Let the platform use the person's data to tailor the service. */
    case Personalisation = 'personalisation';
}
