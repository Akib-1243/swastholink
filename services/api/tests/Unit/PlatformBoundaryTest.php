<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Platform is the lowest domain, so it must not depend on the others.
 */
final class PlatformBoundaryTest extends TestCase
{
    /** Existing model relations. Remove entries when fixed; do not add new ones. */
    private const array KNOWN = [
        'Identity/Models/User.php -> HealthcareNetwork\Patients',
        'Identity/Models/User.php -> HealthcareNetwork\Professionals',
        'Organizations/Models/Organization.php -> HealthcareNetwork\HealthcareOrganizations',
        'Verification/Models/VerificationRequest.php -> HealthcareNetwork\ProfessionalCredentials',
    ];

    public function test_platform_gains_no_dependency_on_another_domain(): void
    {
        $root = dirname(__DIR__, 2).'/app/Modules/Platform';
        $found = [];
        /** @var \SplFileInfo $file */
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $path = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            preg_match_all('/App\\\\Modules\\\\((?!Platform\\\\)\w+\\\\\w+)/', (string) file_get_contents($file->getPathname()), $matches);
            foreach ($matches[1] as $module) {
                $found[] = "{$path} -> {$module}";
            }
        }
        $found = array_values(array_unique($found));
        sort($found);

        $this->assertSame(self::KNOWN, $found);
    }
}
