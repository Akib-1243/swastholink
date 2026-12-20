"""Deterministic chunking of bounded assistant text for a streaming transport."""

MAX_CHUNKS = 64


def chunks(text: str, size: int = 240) -> list[str]:
    if not isinstance(text, str) or len(text) > 1200:
        raise ValueError("Text exceeds the local bound")
    if not 1 <= size <= 1200:
        raise ValueError("Invalid chunk size")
    parts = [text[i:i + size] for i in range(0, len(text), size)]
    if len(parts) > MAX_CHUNKS:
        raise ValueError("Too many chunks")
    return parts
