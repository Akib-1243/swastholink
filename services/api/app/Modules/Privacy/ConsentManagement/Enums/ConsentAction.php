<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Enums;

/** Writing does not include reading; a patient grants each one. */
enum ConsentAction: string
{
    case Read = 'read';
    case Write = 'write';
}
