<?php

declare(strict_types=1);

namespace App\Integrations\Healthcare\Protocols\FHIR;

use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use Illuminate\Support\Carbon;

/**
 * Turns the supported part of three FHIR R4 resources into our own fields.
 *
 * Anything it does not know is refused, not ignored: a dropped field could change the meaning
 * of a result. This is a small, fixed mapping and not full FHIR conformance. It also reads the
 * laboratory reports of the Bangladesh Core guide (bd.fhir.core 0.5.0, https://fhir.dghs.gov.bd/core).
 *
 * @phpstan-type ObservationData array{display: string, code_system: string|null, code: string|null, value_kind: string, value_numeric: string|null, value_text: string|null, value_boolean: bool|null, unit: string|null, unit_system: string|null, unit_code: string|null, value_code_system: string|null, value_code: string|null, interpretation: string|null, reference_range: string|null}
 */
final class FhirResourceMapper
{
    public const string VERSION = 'fhir-r4-v2';

    /** The national health ID. */
    public const string UHID = 'http://dghs.gov.bd/identifier/uhid';

    private const string INTERPRETATION = 'http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation';

    private const array INTERPRETATIONS = ['N', 'A', 'AA', 'H', 'HH', 'L', 'LL', 'POS', 'NEG', 'IND'];

    /** LOINC "Laboratory report", which every Bangladesh Core report carries. It says nothing about the test. */
    private const string GENERIC_REPORT = '11502-2';

    private const string UCUM = 'http://unitsofmeasure.org';

    private const array CODE_SYSTEMS = ['http://loinc.org' => 'loinc', 'http://snomed.info/sct' => 'snomed-ct'];

    /** These describe the resource or its context and do not change the result. */
    private const array IGNORED = ['resourceType', 'id', 'meta', 'language', 'text', 'identifier', 'category', 'performer', 'encounter', 'specimen'];

    private const array PATIENT = ['name', 'gender', 'birthDate', 'active', 'telecom', 'address', 'extension', 'maritalStatus', 'photo', 'communication', 'contact', 'generalPractitioner', 'managingOrganization'];

    private const array OBSERVATION = ['status', 'code', 'subject', 'effectiveDateTime', 'issued', 'valueQuantity', 'valueString', 'valueBoolean', 'valueCodeableConcept', 'interpretation', 'referenceRange', 'derivedFrom'];

    private const array PANEL = ['status', 'code', 'subject', 'effectiveDateTime', 'issued', 'hasMember'];

    private const array REPORT = ['status', 'code', 'subject', 'effectiveDateTime', 'issued', 'result', 'conclusion', 'resultsInterpreter'];

    /**
     * The keys a person may be mapped under: the system's own number, and the national health ID
     * as "uhid:...", so that the two can never be mistaken for each other.
     *
     * @param  array<array-key, mixed>  $resource
     * @return array{keys: list<string>, birthDate: string|null}
     */
    public function patient(array $resource, string $identifierSystem): array
    {
        $this->allowOnly($resource, self::PATIENT);
        $keys = [];
        foreach ($this->items($resource['identifier'] ?? null) as $identifier) {
            $prefix = match ($identifier['system'] ?? null) {
                $identifierSystem => '',
                self::UHID => 'uhid:',
                default => null,
            };
            if ($prefix === null) {
                continue;
            }
            $value = $identifier['value'] ?? null;
            // Two numbers of one kind cannot name one patient.
            if (! is_string($value) || preg_match('/^[A-Za-z0-9._\-]{1,120}$/D', $value) !== 1 || isset($keys[$prefix])) {
                $this->refuse($resource, ExchangeErrorCode::PatientIdentifier);
            }
            $keys[$prefix] = $prefix.$value;
        }
        if ($keys === []) {
            $this->refuse($resource, ExchangeErrorCode::PatientIdentifier);
        }
        $birthDate = $resource['birthDate'] ?? null;

        return ['keys' => array_values($keys), 'birthDate' => is_string($birthDate) ? $birthDate : null];
    }

    /**
     * @param  array<array-key, mixed>  $resource
     * @return ObservationData
     */
    public function observation(array $resource): array
    {
        $this->allowOnly($resource, self::OBSERVATION);
        $this->requireFinal($resource);
        [$display, $system, $code] = $this->code($resource);
        $data = ['display' => $display, 'code_system' => $system, 'code' => $code, 'value_kind' => '', 'value_numeric' => null,
            'value_text' => null, 'value_boolean' => null, 'unit' => null, 'unit_system' => null, 'unit_code' => null,
            'value_code_system' => null, 'value_code' => null, 'interpretation' => $this->interpretation($resource), 'reference_range' => $this->referenceRange($resource)];

        $values = array_values(array_intersect(['valueQuantity', 'valueString', 'valueBoolean', 'valueCodeableConcept'], array_keys($resource)));
        if (count($values) !== 1) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }
        $value = $resource[$values[0]];

        if ($values[0] === 'valueBoolean' && is_bool($value)) {
            return [...$data, 'value_kind' => 'boolean', 'value_boolean' => $value];
        }
        if ($values[0] === 'valueString' && is_string($value) && trim($value) !== '' && mb_strlen($value) <= 1000) {
            return [...$data, 'value_kind' => 'text', 'value_text' => $value];
        }
        if ($values[0] === 'valueCodeableConcept') {
            [$words, $system, $code] = $this->concept($resource, $value, 1000);

            return [...$data, 'value_kind' => 'text', 'value_text' => $words, 'value_code_system' => $system, 'value_code' => $code];
        }
        // A comparator such as "<" is not in this list, so "<5" is never stored as 5.
        if ($values[0] === 'valueQuantity' && is_array($value) && array_diff(array_keys($value), ['value', 'unit', 'system', 'code']) === []) {
            $number = $value['value'] ?? null;
            $text = is_int($number) || is_float($number) ? (string) json_encode($number) : '';
            $unit = $value['unit'] ?? null;
            $unitCode = $value['code'] ?? null;
            $unitOk = ($unit === null || (is_string($unit) && mb_strlen($unit) <= 64))
                && ($unitCode === null ? ! isset($value['system']) : is_string($unitCode) && strlen($unitCode) <= 64 && ($value['system'] ?? null) === self::UCUM);
            if ($unitOk && preg_match('/^-?\d{1,10}(\.\d{1,6})?$/D', $text) === 1) {
                return [...$data, 'value_kind' => 'numeric', 'value_numeric' => $text, 'unit' => $unit,
                    'unit_system' => $unitCode === null ? null : 'ucum', 'unit_code' => $unitCode];
            }
        }

        $this->refuse($resource, ExchangeErrorCode::InvalidValue);
    }

    /**
     * @param  array<array-key, mixed>  $resource
     * @return array{title: string|null, conclusion: string|null, issued_at: Carbon|null, results: list<string>}
     *                                                                                                           `title` is null when the report does not name its tests.
     */
    public function diagnosticReport(array $resource): array
    {
        $this->allowOnly($resource, self::REPORT);
        $this->requireFinal($resource);
        $conclusion = $resource['conclusion'] ?? null;
        if ($conclusion !== null && (! is_string($conclusion) || mb_strlen($conclusion) > 5000)) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }

        [$title, , $code] = $this->code($resource);
        $generic = $code === self::GENERIC_REPORT && ! isset($resource['code']['text']);

        return ['title' => $generic ? null : $title, 'conclusion' => $conclusion,
            'issued_at' => isset($resource['issued']) ? $this->moment($resource, 'issued') : null, 'results' => $this->references($resource, 'result')];
    }

    /**
     * A panel such as a blood count. It groups results and has no value of its own.
     *
     * @param  array<array-key, mixed>  $resource
     * @return array{title: string, members: list<string>}
     */
    public function panel(array $resource): array
    {
        $this->allowOnly($resource, self::PANEL);
        $this->requireFinal($resource);
        $this->eventAt($resource);

        return ['title' => $this->code($resource)[0], 'members' => $this->references($resource, 'hasMember')];
    }

    /**
     * Every reference in a list, at least one and each only once.
     *
     * @param  array<array-key, mixed>  $resource
     * @return list<string>
     */
    public function references(array $resource, string $field): array
    {
        $references = [];
        foreach (is_array($resource[$field] ?? null) ? $resource[$field] : [] as $reference) {
            $references[] = $this->reference($resource, $reference);
        }
        if ($references === [] || count(array_unique($references)) !== count($references)) {
            $this->refuse($resource, ExchangeErrorCode::InvalidReference);
        }

        return $references;
    }

    /**
     * When it happened. The time of issue is used only when nothing better is known.
     *
     * @param  array<array-key, mixed>  $resource
     */
    public function eventAt(array $resource): Carbon
    {
        return $this->moment($resource, isset($resource['effectiveDateTime']) ? 'effectiveDateTime' : 'issued');
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    public function reference(array $resource, mixed $reference): string
    {
        $target = is_array($reference) ? ($reference['reference'] ?? null) : null;
        if (! is_string($target) || $target === '') {
            $this->refuse($resource, ExchangeErrorCode::InvalidReference);
        }

        return $target;
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function moment(array $resource, string $field): Carbon
    {
        $value = $resource[$field] ?? null;
        // A date without a time, or a time without a zone, would have to be guessed.
        if (is_string($value) && preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(\.\d{1,6})?(Z|[+-]\d\d:\d\d)$/D', $value) === 1 && strtotime($value) !== false) {
            $moment = Carbon::parse($value)->utc();
            if ($moment->year >= 1900 && $moment->lte(now()->addMinutes(5))) {
                return $moment;
            }
        }
        $this->refuse($resource, ExchangeErrorCode::InvalidTime);
    }

    /**
     * @param  array<array-key, mixed>  $resource
     * @return array{string, string|null, string|null} The words, and the code with its system.
     */
    private function code(array $resource): array
    {
        return $this->concept($resource, $resource['code'] ?? null, 255);
    }

    /**
     * Local codes may stand beside a known one, but not alone: then nobody here could read them.
     *
     * @param  array<array-key, mixed>  $resource
     * @return array{string, string|null, string|null} The words, and the code with its system.
     */
    private function concept(array $resource, mixed $concept, int $maxLength): array
    {
        $concept = is_array($concept) ? $concept : [];
        $codings = $this->items($concept['coding'] ?? null);
        $chosen = null;
        foreach ($codings as $coding) {
            $system = is_string($coding['system'] ?? null) ? (self::CODE_SYSTEMS[$coding['system']] ?? null) : null;
            if ($system === null) {
                continue;
            }
            if (! is_string($coding['code'] ?? null) || preg_match('/^[A-Za-z0-9.\-]{1,64}$/D', $coding['code']) !== 1) {
                $this->refuse($resource, ExchangeErrorCode::UnsupportedCode);
            }
            if ($chosen === null || ($system === 'loinc' && $chosen[0] !== 'loinc')) {
                $chosen = [$system, $coding['code'], $coding['display'] ?? null];
            }
        }
        if ($codings !== [] && $chosen === null) {
            $this->refuse($resource, ExchangeErrorCode::UnsupportedCode);
        }

        $words = $concept['text'] ?? $chosen[2] ?? null;
        if (! is_string($words) || trim($words) === '' || mb_strlen($words) > $maxLength) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }

        return [trim($words), $chosen[0] ?? null, $chosen[1] ?? null];
    }

    /**
     * The laboratory's own flag, such as "H" for high.
     *
     * @param  array<array-key, mixed>  $resource
     */
    private function interpretation(array $resource): ?string
    {
        if (! isset($resource['interpretation'])) {
            return null;
        }
        $codes = [];
        foreach ($this->items($resource['interpretation']) as $concept) {
            foreach ($this->items($concept['coding'] ?? null) as $coding) {
                if (($coding['system'] ?? null) === self::INTERPRETATION) {
                    $codes[] = $coding['code'] ?? null;
                }
            }
        }
        if (count($codes) !== 1 || ! in_array($codes[0], self::INTERPRETATIONS, true)) {
            $this->refuse($resource, ExchangeErrorCode::UnsupportedCode);
        }

        return $codes[0];
    }

    /**
     * One plain range. Ranges for an age or a group are refused, because someone would have to choose.
     *
     * @param  array<array-key, mixed>  $resource
     */
    private function referenceRange(array $resource): ?string
    {
        if (! isset($resource['referenceRange'])) {
            return null;
        }
        $ranges = $this->items($resource['referenceRange']);
        $range = $ranges[0] ?? [];
        if (count($ranges) !== 1 || array_diff(array_keys($range), ['low', 'high', 'text']) !== []) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }
        $text = $range['text'] ?? null;
        if ($text === null) {
            $low = $this->limit($resource, $range['low'] ?? null);
            $high = $this->limit($resource, $range['high'] ?? null);
            $text = match (true) {
                $low !== null && $high !== null => "{$low} - {$high}",
                $low !== null => "≥ {$low}",
                $high !== null => "≤ {$high}",
                default => null,
            };
        }
        if (! is_string($text) || trim($text) === '' || mb_strlen($text) > 255) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }

        return trim($text);
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function limit(array $resource, mixed $limit): ?string
    {
        if ($limit === null) {
            return null;
        }
        $number = is_array($limit) ? ($limit['value'] ?? null) : null;
        $unit = is_array($limit) ? ($limit['unit'] ?? $limit['code'] ?? '') : null;
        if ((! is_int($number) && ! is_float($number)) || ! is_string($unit) || isset($limit['comparator'])) {
            $this->refuse($resource, ExchangeErrorCode::InvalidValue);
        }

        return trim(json_encode($number)." {$unit}");
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function requireFinal(array $resource): void
    {
        if (($resource['status'] ?? null) !== 'final') {
            $this->refuse($resource, ExchangeErrorCode::UnsupportedStatus);
        }
    }

    /**
     * @param  array<array-key, mixed>  $resource
     * @param  list<string>  $fields
     */
    private function allowOnly(array $resource, array $fields): void
    {
        if (array_diff(array_keys($resource), self::IGNORED, $fields) !== []) {
            $this->refuse($resource, ExchangeErrorCode::UnsupportedField);
        }
    }

    /**
     * @return list<array<array-key, mixed>>
     */
    private function items(mixed $value): array
    {
        return is_array($value) ? array_values(array_filter($value, is_array(...))) : [];
    }

    /**
     * @param  array<array-key, mixed>  $resource
     */
    private function refuse(array $resource, ExchangeErrorCode $error): never
    {
        $type = $resource['resourceType'] ?? null;
        $id = $resource['id'] ?? null;

        throw new FhirException($error, is_string($type) ? $type : 'Bundle', is_string($id) ? $id : null);
    }
}
