"""Assembles redacted, filtered and budgeted context from allowed passages."""

from app.features.retrieval.context.redaction import redact_text
from app.features.retrieval.context.schemas import ContextBlock
from app.features.retrieval.context.token_budget import trim
from app.features.retrieval.filters import SourceFilter
from app.features.retrieval.retriever import Passage, rank


def assemble(
    query: str, source_ids: list[str], passages: list[Passage], limit: int = 5
) -> ContextBlock:
    if not 1 <= limit <= 10:
        raise ValueError("Invalid limit")
    allowed = SourceFilter.from_ids(source_ids).apply(passages)
    ranked = rank(query, allowed)[:limit]
    raw = [f"[{p.reference}] {p.label}: {p.value}" for p in ranked]
    redacted_lines = [redact_text(line) for line in raw]
    kept = trim(redacted_lines)
    return ContextBlock(
        text=chr(10).join(kept),
        source_refs=[p.reference for p in ranked[: len(kept)]],
        redacted=kept != raw[: len(kept)],
    )
