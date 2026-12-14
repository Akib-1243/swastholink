<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Services;

final class SyntheticCatalogue
{
    public function search(string $query = '', ?string $category = null): array
    {
        $examples = [
            ['professionals', 'Example cardiologist', 'Fictional professional profile'],
            ['organizations', 'Example heart clinic', 'Fictional organization'],
            ['specialties', 'Cardiology', 'Example specialty category'],
            ['services', 'Cardiology consultation', 'Example service'],
            ['tests', 'ECG', 'Example diagnostic test'],
            ['packages', 'Heart health package', 'Example screening package'],
        ];
        $result = [];
        foreach ($examples as $i => [$type, $title, $description]) {
            if (($category === null || $type === $category) && ($query === '' || stripos($title.' '.$description, $query) !== false)) {
                $result[] = ['id' => 'demo-'.($i + 1), 'category' => $type, 'title' => $title, 'description' => $description];
            }
        }

        return $result;
    }
}
