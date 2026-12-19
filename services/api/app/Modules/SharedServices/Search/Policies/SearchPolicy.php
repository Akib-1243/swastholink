<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Search\Policies;

/**
 * Search needs no decision of its own: SearchQuery reads only what is already
 * public, so anyone signed in may search.
 */
final class SearchPolicy {}
