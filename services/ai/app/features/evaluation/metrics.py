"""Deterministic counts used by the local evaluation harness."""


def accuracy(expected: list[str], actual: list[str]) -> float:
    if len(expected) != len(actual) or not expected:
        raise ValueError("Evaluation sets must be non-empty and aligned")
    hits = sum(1 for e, a in zip(expected, actual, strict=True) if e == a)
    return hits / len(expected)


def summarize(results: list[bool]) -> dict[str, int]:
    if not results:
        raise ValueError("No results")
    passed = sum(1 for r in results if r)
    return {"total": len(results), "passed": passed, "failed": len(results) - passed}
