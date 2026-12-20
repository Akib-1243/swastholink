"""Compares an evaluation run against a stored baseline."""


def compare(baseline: dict[str, int], current: dict[str, int]) -> list[str]:
    if not baseline or not current:
        raise ValueError("Both runs are required")
    failures: list[str] = []
    for key in ("total", "passed", "failed"):
        if current.get(key) != baseline.get(key):
            failures.append(f"{key} changed")
    if current.get("failed", 0) > baseline.get("failed", 0):
        failures.append("regression")
    return failures
