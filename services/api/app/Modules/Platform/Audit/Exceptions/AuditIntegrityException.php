<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Exceptions;

use RuntimeException;

/** Audit history was changed, or code tried to change it. */
final class AuditIntegrityException extends RuntimeException {}
