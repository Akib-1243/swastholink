"""Tracks which supplied sources a result relied on."""

from app.features.retrieval.provenance.citations import verify_citations


class SourceLedger:
    def __init__(self, supplied: set[str]) -> None:
        if len(supplied) > 200:
            raise ValueError("Too many supplied sources")
        self._supplied = frozenset(supplied)

    @property
    def supplied(self) -> frozenset[str]:
        return self._supplied

    def verify(self, used: list[str]) -> tuple[str, ...]:
        return verify_citations(used, set(self._supplied))
