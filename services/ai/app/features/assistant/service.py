"""Extractive benchmark. This module has no database or model access."""

import re
from dataclasses import dataclass
from typing import Literal

from app.features.retrieval.provenance.citations import verify_citations
from app.features.retrieval.retriever import Passage, rank, terms


@dataclass(frozen=True)
class Finding:
    status: Literal["supported", "missing", "conflict", "refused"]
    evidence: tuple[Passage, ...] = ()


def parse_sources(sources: dict[str, str]) -> list[Passage]:
    if not 1 <= len(sources) <= 8:
        raise ValueError("Invalid source count")
    passages = []
    for name, text in sources.items():
        if not re.fullmatch(r"synthetic:[a-z0-9-]{1,48}", name) or len(text) > 12000:
            raise ValueError("Invalid fixture")
        for number, line in enumerate(text.splitlines(), start=1):
            label, sep, value = line.partition(":")
            label, value = label.strip(), value.strip()
            if sep and value and 0 < len(label) <= 64 and len(value) <= 256:
                passages.append(Passage(name, number, label, value))
                if len(passages) > 200:
                    raise ValueError("Too many lines")
    return passages


def lookup(
    field: str, passages: list[Passage], allowed_fields: tuple[str, ...]
) -> Finding:
    """Only a caller-selected, approved field can produce a quoted value."""
    if field not in allowed_fields or not terms(field):
        return Finding("refused")
    matches = tuple(
        p for p in rank(field, passages) if p.label.casefold() == field.casefold()
    )
    if not matches:
        return Finding("missing")
    if len({p.value for p in matches}) > 1:
        return Finding("conflict", matches)
    return Finding("supported", matches)


def disclose(
    finding: Finding,
    current_sources: dict[str, str],
    field: str,
    allowed_fields: tuple[str, ...],
) -> dict:
    """Revalidate each line against the source snapshot immediately before display."""
    current = {p.reference: p for p in parse_sources(current_sources)}
    refs = verify_citations([p.reference for p in finding.evidence], set(current))
    if lookup(field, list(current.values()), allowed_fields) != finding:
        raise ValueError("Source changed")
    return {
        "status": finding.status,
        "value": finding.evidence[0].value if finding.status == "supported" else None,
        "source_refs": list(refs),
    }
