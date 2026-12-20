"""Builds a bounded context block from explicitly allowed passages."""

from app.features.retrieval.retriever import Passage

MAX_BLOCK_CHARS = 6000


def build(passages: list[Passage]) -> str:
    lines = [f"[{p.reference}] {p.label}: {p.value}" for p in passages]
    text = chr(10).join(lines)
    if len(text) > MAX_BLOCK_CHARS:
        raise ValueError("Context exceeds local bound")
    return text
