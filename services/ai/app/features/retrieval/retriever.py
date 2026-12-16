"""In-memory lexical ranking of an already scoped set of short passages."""

import math
import unicodedata
from collections import Counter
from dataclasses import dataclass


@dataclass(frozen=True)
class Passage:
    source_id: str
    line: int
    label: str
    value: str

    @property
    def reference(self) -> str:
        return f"{self.source_id}#L{self.line}"


def terms(text: str) -> Counter[str]:
    clean = unicodedata.normalize("NFC", text.casefold())
    # Preserve combining marks in Bangla words.
    return Counter(
        "".join(
            char if unicodedata.category(char)[0] in "LMN" else " " for char in clean
        ).split()
    )


def rank(query: str, passages: list[Passage]) -> list[Passage]:
    """Rank by cosine similarity over TF-IDF vectors, retaining ties in source order."""
    if len(query) > 160 or len(passages) > 200:
        raise ValueError("Search exceeds local bounds")
    labels = [terms(p.label) for p in passages]
    counts = Counter(term for label in labels for term in label)
    weights = {
        term: 1 + math.log((1 + len(labels)) / (1 + freq))
        for term, freq in counts.items()
    }

    def vector(tokens: Counter[str]) -> dict[str, float]:
        raw = {
            term: count * weights[term]
            for term, count in tokens.items()
            if term in weights
        }
        length = math.hypot(*raw.values())
        return {term: value / length for term, value in raw.items()}

    target = vector(terms(query))
    scored = []
    for label, passage in zip(labels, passages, strict=True):
        score = sum(
            target.get(term, 0) * weight for term, weight in vector(label).items()
        )
        if score > 0:
            scored.append((score, passage))
    return [passage for _, passage in sorted(scored, key=lambda pair: -pair[0])]
