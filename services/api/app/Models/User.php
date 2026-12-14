<?php

namespace App\Models;

use App\Modules\Platform\Identity\Models\User;

// Compatibility alias for the installed Laravel starter.
class_alias(User::class, __NAMESPACE__.'\\User');
