"""Monotonic version numbers for knowledge documents."""


def next_version(existing: list[int]) -> int:
    if any(not isinstance(v, int) or isinstance(v, bool) or v < 1 for v in existing):
        raise ValueError("Invalid versions")
    return max(existing, default=0) + 1
