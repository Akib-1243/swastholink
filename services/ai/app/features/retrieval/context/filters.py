"""Filtering applied to passages before context assembly."""

from app.features.retrieval.retriever import Passage


def by_labels(
    passages: list[Passage], labels: tuple[str, ...] | None = None
) -> list[Passage]:
    if labels is None:
        return [p for p in passages if p.value.strip()]
    allowed = {label.casefold() for label in labels if isinstance(label, str)}
    return [p for p in passages if p.label.casefold() in allowed and p.value.strip()]
