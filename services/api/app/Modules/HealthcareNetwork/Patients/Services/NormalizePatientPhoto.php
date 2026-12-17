<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

final class NormalizePatientPhoto
{
    public function jpegBase64(UploadedFile $file): string
    {
        abort_unless(extension_loaded('gd'), 503, 'Photo processing is unavailable.');
        $bytes = $file->get();
        $size = is_string($bytes) ? @getimagesizefromstring($bytes) : false;
        if ($size === false || ! in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)
            || min($size[0], $size[1]) < 1 || max($size[0], $size[1]) > 4096
            || $size[0] * $size[1] > 8_000_000) {
            $this->invalidPhoto();
        }

        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            $this->invalidPhoto();
        }

        $scale = min(1, 320 / max($size[0], $size[1]));
        $width = max(1, (int) round($size[0] * $scale));
        $height = max(1, (int) round($size[1] * $scale));
        $output = imagecreatetruecolor($width, $height);
        if ($output === false) {
            abort(503, 'Photo processing is unavailable.');
        }
        imagefill($output, 0, 0, imagecolorallocate($output, 255, 255, 255));
        imagecopyresampled($output, $source, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
        ob_start();
        try {
            $written = imagejpeg($output, null, 80);
            $jpeg = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        abort_unless($written && is_string($jpeg) && $jpeg !== '' && strlen($jpeg) <= 131072, 503, 'Photo processing is unavailable.');

        return base64_encode($jpeg);
    }

    private function invalidPhoto(): never
    {
        throw ValidationException::withMessages(['photo' => 'Choose a readable JPEG or PNG image within the size limits.']);
    }
}
