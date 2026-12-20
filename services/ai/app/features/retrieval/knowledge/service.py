"""Facade over one bounded in-process knowledge store."""

from app.features.retrieval.knowledge.ingestion import ingest
from app.features.retrieval.knowledge.repository import KnowledgeRepository

_default = KnowledgeRepository()


def ingest_document(source_id: str, text: str, approved: bool = False) -> dict:
    return ingest(_default, source_id, text, approved)


def approved_sources() -> list[str]:
    names: list[str] = []
    for source_id in _default.source_ids():
        latest = _default.latest(source_id)
        if latest is not None and latest.approved:
            names.append(source_id)
    return names


def reset() -> None:
    global _default
    _default = KnowledgeRepository()
