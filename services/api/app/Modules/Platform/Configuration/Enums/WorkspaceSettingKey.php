<?php

declare(strict_types=1);

namespace App\Modules\Platform\Configuration\Enums;

/** The only settings a workspace can store. Never a password or an access key. */
enum WorkspaceSettingKey: string
{
    case TimeZone = 'time_zone';
    case WeekStartsOn = 'week_starts_on';

    /**
     * @return list<mixed>
     */
    public function rules(): array
    {
        return match ($this) {
            self::TimeZone => ['required', 'string', 'timezone:all'],
            self::WeekStartsOn => ['required', 'string', 'in:saturday,sunday,monday'],
        };
    }
}
