"""Consent-filtered retrieval over caller-supplied passages only."""

from app.features.retrieval.filters import SourceFilter
from app.features.retrieval.reranker import rerank
from app.features.retrieval.retriever import Passage, rank


def search(
    query: str, source_ids: list[str], passages: list[Passage], limit: int = 10
) -> list[Passage]:
    if not isinstance(query, str) or not 1 <= len(query) <= 160:
        raise ValueError("Invalid query length")
    allowed = SourceFilter.from_ids(source_ids).apply(passages)
    ranked = rank(query, allowed)
    total = len(ranked) or 1
    scored = [((total - i) / total, p) for i, p in enumerate(ranked)]
    return rerank(scored, limit)
