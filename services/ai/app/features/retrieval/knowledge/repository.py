"""In-memory versioned knowledge store. It holds only caller-supplied documents."""

from dataclasses import dataclass


@dataclass(frozen=True)
class KnowledgeDocument:
    source_id: str
    version: int
    text: str
    approved: bool = False


class KnowledgeRepository:
    def __init__(self, limit: int = 50) -> None:
        if not 1 <= limit <= 200:
            raise ValueError("Invalid repository limit")
        self._limit = limit
        self._documents: dict[str, list[KnowledgeDocument]] = {}

    def save(self, document: KnowledgeDocument) -> None:
        history = self._documents.setdefault(document.source_id, [])
        if any(d.version == document.version for d in history):
            raise ValueError("Version already exists")
        if len(self._documents) > self._limit:
            raise ValueError("Repository is full")
        history.append(document)

    def versions(self, source_id: str) -> list[KnowledgeDocument]:
        return list(self._documents.get(source_id, []))

    def latest(self, source_id: str) -> KnowledgeDocument | None:
        versions = self._documents.get(source_id)
        return max(versions, key=lambda d: d.version) if versions else None

    def source_ids(self) -> list[str]:
        return sorted(self._documents)

    def retire(self, source_id: str) -> int:
        return len(self._documents.pop(source_id, []))
