<?php

declare(strict_types=1);

namespace App\Integrations\Healthcare\Protocols\FHIR\Validators;

use App\Integrations\Healthcare\Protocols\FHIR\FhirException;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;

/** Checks the shape of a bundle before anything in it is read. */
final class FhirBundleValidator
{
    private const int MAX_ENTRIES = 50;

    /** Who did it and at which visit. These are read past: no visit, provider or facility is made from them. */
    private const array CONTEXT = ['Encounter', 'Organization', 'Practitioner'];

    /** Names, addresses and similar details of the Bangladesh Core guide. We keep our own. */
    private const string BD_EXTENSIONS = 'https://fhir.dghs.gov.bd/core/StructureDefinition/';

    private const string RELIGION = 'http://hl7.org/fhir/StructureDefinition/patient-religion';

    /**
     * @param  array<array-key, mixed>  $bundle
     * @return array{patient: array<array-key, mixed>, observations: array<string, array<array-key, mixed>>, panels: array<string, array<array-key, mixed>>, reports: array<string, array<array-key, mixed>>, context: list<array<array-key, mixed>>, references: array<string, string>}
     *                                                                                                                                                                                                                                                                                   `references` maps every way to name a resource to "Type/id".
     */
    public function read(array $bundle): array
    {
        $entries = $bundle['entry'] ?? null;
        // Only "collection": the other types ask for FHIR behaviour that is not offered here.
        if (($bundle['resourceType'] ?? null) !== 'Bundle' || ($bundle['type'] ?? null) !== 'collection'
            || ! is_array($entries) || ! array_is_list($entries) || $entries === [] || count($entries) > self::MAX_ENTRIES) {
            throw new FhirException(ExchangeErrorCode::InvalidBundle);
        }
        // A modifier changes the meaning of everything around it.
        $this->refuseKeys($bundle, ['modifierExtension', 'implicitRules', 'contained']);

        $resources = ['Patient' => [], 'Observation' => [], 'DiagnosticReport' => [], ...array_fill_keys(self::CONTEXT, [])];
        $references = [];
        foreach ($entries as $entry) {
            $resource = is_array($entry) ? ($entry['resource'] ?? null) : null;
            $type = is_array($resource) ? ($resource['resourceType'] ?? null) : null;
            $id = is_array($resource) ? ($resource['id'] ?? null) : null;
            if (! is_array($entry) || ! is_array($resource) || ! is_string($type) || ! is_string($id) || preg_match('/^[A-Za-z0-9\-.]{1,64}$/D', $id) !== 1) {
                throw new FhirException(ExchangeErrorCode::InvalidBundle);
            }
            if (! isset($resources[$type])) {
                // The sender chose this text, so only a plain FHIR type name is kept.
                throw new FhirException(ExchangeErrorCode::UnsupportedResource, preg_match('/^[A-Z][A-Za-z]{1,40}$/D', $type) === 1 ? $type : 'Bundle', $id);
            }
            if (isset($resources[$type][$id])) {
                throw new FhirException(ExchangeErrorCode::DuplicateEntry, $type, $id);
            }
            $resources[$type][$id] = $resource;
            if (in_array($type, ['Patient', ...self::CONTEXT], true)) {
                $this->refuseUnknownExtensions($resource, $type, $id);
            } else {
                $this->refuseKeys($resource, ['extension']);
            }

            $references["{$type}/{$id}"] = "{$type}/{$id}";
            $url = $entry['fullUrl'] ?? null;
            if ($url !== null) {
                if (! is_string($url) || ($references[$url] ?? "{$type}/{$id}") !== "{$type}/{$id}") {
                    throw new FhirException(ExchangeErrorCode::InvalidReference, $type, $id);
                }
                $references[$url] = "{$type}/{$id}";
            }
        }
        if (count($resources['Patient']) !== 1) {
            throw new FhirException(ExchangeErrorCode::PatientIdentifier, 'Patient');
        }
        if ($resources['Observation'] === [] && $resources['DiagnosticReport'] === []) {
            throw new FhirException(ExchangeErrorCode::InvalidBundle);
        }

        $isPanel = fn (array $observation): bool => isset($observation['hasMember']);

        return ['patient' => array_values($resources['Patient'])[0],
            'observations' => array_filter($resources['Observation'], fn (array $observation): bool => ! $isPanel($observation)),
            'panels' => array_filter($resources['Observation'], $isPanel), 'reports' => $resources['DiagnosticReport'],
            'context' => array_merge(...array_map(fn (string $type): array => array_values($resources[$type]), self::CONTEXT)), 'references' => $references];
    }

    /**
     * @param  array<array-key, mixed>  $value
     */
    private function refuseUnknownExtensions(array $value, string $type, string $id): void
    {
        foreach ($value as $key => $child) {
            if ($key === 'extension') {
                foreach (is_array($child) ? $child : [null] as $extension) {
                    $url = is_array($extension) ? ($extension['url'] ?? null) : null;
                    if (! is_string($url) || ($url !== self::RELIGION && ! str_starts_with($url, self::BD_EXTENSIONS))) {
                        throw new FhirException(ExchangeErrorCode::UnsupportedField, $type, $id);
                    }
                }
            } elseif (is_array($child)) {
                $this->refuseUnknownExtensions($child, $type, $id);
            }
        }
    }

    /**
     * @param  array<array-key, mixed>  $value
     * @param  list<string>  $keys
     */
    private function refuseKeys(array $value, array $keys): void
    {
        foreach ($value as $key => $child) {
            if (in_array($key, $keys, true)) {
                throw new FhirException(ExchangeErrorCode::UnsupportedField);
            }
            if (is_array($child)) {
                $this->refuseKeys($child, $keys);
            }
        }
    }
}
