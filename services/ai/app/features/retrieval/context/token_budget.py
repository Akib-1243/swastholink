"""Conservative word-based token budget for local context assembly."""

MAX_TOKENS = 1500


def estimate(text: str) -> int:
    if not isinstance(text, str):
        raise ValueError("Text required")
    return len(text.split())


def trim(lines: list[str], budget: int = MAX_TOKENS) -> list[str]:
    if not 1 <= budget <= MAX_TOKENS:
        raise ValueError("Invalid token budget")
    kept: list[str] = []
    used = 0
    for line in lines:
        cost = max(1, estimate(line))
        if used + cost > budget:
            break
        kept.append(line)
        used += cost
    return kept
