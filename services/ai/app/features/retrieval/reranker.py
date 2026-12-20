"""Stable reranking of scored passages within local bounds."""

from app.features.retrieval.retriever import Passage


def rerank(scored: list[tuple[float, Passage]], limit: int = 10) -> list[Passage]:
    if not 1 <= limit <= 50:
        raise ValueError("Invalid limit")
    ordered = sorted(scored, key=lambda pair: (-pair[0], pair[1].source_id, pair[1].line))
    return [passage for _, passage in ordered[:limit]]
