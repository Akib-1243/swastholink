<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Requests;

/** The base rules make every field optional and the version required for PATCH. */
final class UpdateOrganizationTypeRequest extends StoreOrganizationTypeRequest {}
