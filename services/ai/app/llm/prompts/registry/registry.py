"""Registry of approved prompt templates. Templates never contain patient data."""

from app.llm.prompts.loader import load

MAX_TEMPLATES = 32
_TEMPLATES: dict[str, str] = {}


def register(name: str, template: str) -> None:
    if not isinstance(name, str) or not 1 <= len(name) <= 64:
        raise ValueError("Invalid template name")
    if not isinstance(template, str) or not 1 <= len(template) <= 4000:
        raise ValueError("Invalid template")
    if name not in _TEMPLATES and len(_TEMPLATES) >= MAX_TEMPLATES:
        raise ValueError("Template registry is full")
    _TEMPLATES[name] = template


def render(name: str, values: dict[str, str]) -> str:
    if name not in _TEMPLATES:
        raise LookupError("Unknown prompt template")
    return load(_TEMPLATES[name], values)


def names() -> list[str]:
    return sorted(_TEMPLATES)
