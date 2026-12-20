"""Weighted scoring for the fixed evaluation cases."""

MAX_CASES = 200


def weighted(cases: list[tuple[bool, float]]) -> float:
    if not cases or len(cases) > MAX_CASES:
        raise ValueError("Invalid case count")
    if any(weight <= 0 for _, weight in cases):
        raise ValueError("Weight must be positive")
    total = sum(weight for _, weight in cases)
    return sum(weight for ok, weight in cases if ok) / total
