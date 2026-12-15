<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Enums;

/** Why a bundle was not imported. Codes are safe to show: they hold no medical content. */
enum ExchangeErrorCode: string
{
    case InvalidBundle = 'invalid_bundle';
    case UnsupportedResource = 'unsupported_resource';
    case UnsupportedField = 'unsupported_field';
    case UnsupportedStatus = 'unsupported_status';
    case UnsupportedCode = 'unsupported_code';
    case DuplicateEntry = 'duplicate_entry';
    case InvalidReference = 'invalid_reference';
    case InvalidTime = 'invalid_time';
    case InvalidValue = 'invalid_value';
    case PatientIdentifier = 'patient_identifier';
    case PatientNotMapped = 'patient_not_mapped';
    case PatientMismatch = 'patient_mismatch';
    case ConsentMissing = 'consent_missing';
    /** The same resource version arrived before with other content, or for another patient. */
    case VersionConflict = 'version_conflict';
    /** A new version of a resource that is already here. It is never overwritten by itself. */
    case ResourceChanged = 'resource_changed';
    case Internal = 'internal_error';

    /** Whether the same bundle can succeed later, after someone fixes the mapping or the patient gives consent. */
    public function retryable(): bool
    {
        return in_array($this, [self::PatientNotMapped, self::PatientMismatch, self::ConsentMissing, self::Internal], true);
    }
}
