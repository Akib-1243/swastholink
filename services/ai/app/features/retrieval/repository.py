"""In-memory passage repository. It holds only caller-supplied scoped lines."""

from app.features.retrieval.retriever import Passage


class PassageRepository:
    def __init__(self, passages: list[Passage] | None = None, limit: int = 200) -> None:
        if not 1 <= limit <= 200:
            raise ValueError("Invalid repository limit")
        self._limit = limit
        self._passages: dict[str, Passage] = {}
        for passage in passages or []:
            self.add(passage)

    def add(self, passage: Passage) -> None:
        if len(self._passages) >= self._limit and passage.reference not in self._passages:
            raise ValueError("Repository is full")
        self._passages[passage.reference] = passage

    def delete_source(self, source_id: str) -> int:
        keys = [key for key, p in self._passages.items() if p.source_id == source_id]
        for key in keys:
            del self._passages[key]
        return len(keys)

    def all(self) -> list[Passage]:
        return list(self._passages.values())
