"""Passage filters applied before any ranking."""

from dataclasses import dataclass

from app.features.retrieval.retriever import Passage


@dataclass(frozen=True)
class SourceFilter:
    allowed_sources: frozenset[str]

    @classmethod
    def from_ids(cls, source_ids: list[str]) -> "SourceFilter":
        if len(source_ids) > 8 or len(set(source_ids)) != len(source_ids):
            raise ValueError("Invalid source list")
        if any(not isinstance(s, str) or not 1 <= len(s) <= 64 for s in source_ids):
            raise ValueError("Invalid source identifier")
        return cls(frozenset(source_ids))

    def apply(self, passages: list[Passage]) -> list[Passage]:
        return [p for p in passages if p.source_id in self.allowed_sources]
