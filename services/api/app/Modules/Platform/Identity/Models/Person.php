<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Models;

/**
 * The human behind an account, as administrators see them.
 *
 * Stored in `users`: an account holds its person's details, and the patient or
 * professional records belong to other domains.
 */
final class Person extends User
{
    protected $table = 'users';
}
