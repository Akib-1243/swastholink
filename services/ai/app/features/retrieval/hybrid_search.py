"""Lexical ranking blended with an optional caller-supplied local relevance score."""

from app.features.retrieval.retriever import Passage, rank


def hybrid_rank(
    query: str,
    passages: list[Passage],
    vector_scores: dict[str, float] | None = None,
    alpha: float = 0.5,
) -> list[tuple[float, Passage]]:
    if not 0.0 <= alpha <= 1.0:
        raise ValueError("Invalid blend weight")
    lexical = rank(query, passages)
    if not lexical:
        return []
    total = len(lexical)
    scored: list[tuple[float, Passage]] = []
    for index, passage in enumerate(lexical):
        base = (total - index) / total
        extra = (vector_scores or {}).get(passage.reference)
        score = base if extra is None else alpha * base + (1 - alpha) * min(max(extra, 0.0), 1.0)
        scored.append((score, passage))
    return sorted(scored, key=lambda pair: (-pair[0], pair[1].source_id, pair[1].line))
