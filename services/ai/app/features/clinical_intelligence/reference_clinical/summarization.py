"""Deterministic extractive draft summary of supplied passages for clinician review."""

from app.features.retrieval.retriever import Passage
from app.features.safety.clinical_guardrails import DISCLAIMER


def summarize(passages: list[Passage], max_lines: int = 20) -> str:
    if not 1 <= max_lines <= 20:
        raise ValueError("Invalid line limit")
    selected = passages[:max_lines]
    if not selected:
        raise ValueError("No passages supplied")
    lines = [f"{p.label}: {p.value} [{p.reference}]" for p in selected]
    return "Draft for clinician review:" + chr(10) + chr(10).join(lines) + chr(10) + DISCLAIMER
