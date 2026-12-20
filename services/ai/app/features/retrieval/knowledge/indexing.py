"""Chunks one knowledge document for later retrieval within local bounds."""

from app.features.retrieval.knowledge.chunking import chunk_text


def index(text: str, size: int = 200, overlap: int = 20) -> list[dict]:
    if not 20 <= size <= 1000:
        raise ValueError("Invalid chunk size")
    chunks = chunk_text(text, size, overlap)
    return [
        {"ordinal": i, "start": c.start, "end": c.end, "text": c.text}
        for i, c in enumerate(chunks)
    ]
