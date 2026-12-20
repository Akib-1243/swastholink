"""Bounded prompt templates for the assistant. No user secrets or source text leave here."""

from string import Template

MAX_PROMPT = 8000

TEMPLATES = {
    "explain_report": Template(
        "Explain the quoted value using only the supplied lines. "
        "Cite each line reference. Question: $question. Sources: $sources"
    ),
    "summarize_records": Template(
        "Summarize the supplied lines without inventing facts. "
        "Question: $question. Sources: $sources"
    ),
}


def render(name: str, question: str, sources: str) -> str:
    if name not in TEMPLATES:
        raise ValueError("Unknown prompt template")
    if not 1 <= len(question) <= 160 or not 1 <= len(sources) <= 6000:
        raise ValueError("Invalid prompt input")
    text = TEMPLATES[name].substitute(question=question, sources=sources)
    if len(text) > MAX_PROMPT:
        raise ValueError("Prompt exceeds local bound")
    return text
