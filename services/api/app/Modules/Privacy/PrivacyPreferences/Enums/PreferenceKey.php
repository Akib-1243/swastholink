<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Enums;

/** Everything starts switched off; a missing row means no. */
enum PreferenceKey: string
{
    case AiAssistance = 'ai_assistance';
    case Analytics = 'analytics';
    case Marketing = 'marketing';
}
