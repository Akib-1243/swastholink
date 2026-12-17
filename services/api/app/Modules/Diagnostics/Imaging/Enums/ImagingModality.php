<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Enums;

/** The DICOM codes of the machines in common use. */
enum ImagingModality: string
{
    case ComputedRadiography = 'CR';
    case DigitalRadiography = 'DX';
    case ComputedTomography = 'CT';
    case MagneticResonance = 'MR';
    case Ultrasound = 'US';
    case Mammography = 'MG';
    case Angiography = 'XA';
    case Fluoroscopy = 'RF';
    case NuclearMedicine = 'NM';
    case PositronEmission = 'PT';
    case Other = 'OT';
}
