<?php

declare(strict_types=1);
use App\Shared\Http\ProblemDetails;
use App\Shared\Support\FeatureRegistry;
use App\Shared\Support\ProductRegistry;
use App\Shared\ValueObjects\DateRange;
use App\Shared\ValueObjects\Money;

foreach (['ValueObjects/Money', 'ValueObjects/DateRange', 'Support/FeatureRegistry', 'Support/ProductRegistry', 'Http/ProblemDetails'] as $file) {
    require __DIR__.'/../app/Shared/'.$file.'.php';
}
function check(bool $ok): void
{
    if (! $ok) {
        throw new RuntimeException('Check failed');
    }
}
$m = new Money('123.450', 'BDT');
check($m->jsonSerialize() === ['amount' => '123.450', 'currency' => 'BDT']);
try {
    new Money('1e3', 'BDT');
    throw new RuntimeException('Accepted exponent');
} catch (InvalidArgumentException) {
}
$a = new DateTimeImmutable('2026-01-01T00:00:00Z');
$b = $a->modify('+1 day');
$r = new DateRange($a, $b);
check($r->contains($a));
check(! $r->contains($b));
check(count(FeatureRegistry::names(require __DIR__.'/../config/features.php')) === 23);
check(count(ProductRegistry::HISTORICAL) === 12);
check(ProblemDetails::payload(500, 'test')['title'] === 'Internal server error');
echo "7 standalone checks passed\n";
