"""Maps draft fields to the supplied line references they came from."""

from app.features.retrieval.retriever import Passage


def references_for(passages: list[Passage], labels: tuple[str, ...]) -> dict[str, list[str]]:
    wanted = {label.casefold() for label in labels}
    out: dict[str, list[str]] = {}
    for passage in passages:
        if passage.label.casefold() in wanted:
            out.setdefault(passage.label, []).append(passage.reference)
    return out
