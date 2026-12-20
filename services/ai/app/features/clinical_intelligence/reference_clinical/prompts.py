"""Fixed templates for draft clinical summaries. Output is never a diagnosis."""

from string import Template

SUMMARY_TEMPLATE = Template(
    "Draft a neutral summary of the supplied lines only. Do not diagnose or prescribe. "
    "Cite each line reference. Lines: $lines"
)
MAX_PROMPT = 6000


def render(lines: str) -> str:
    if not isinstance(lines, str) or not 1 <= len(lines) <= 5000:
        raise ValueError("Invalid summary input")
    text = SUMMARY_TEMPLATE.substitute(lines=lines)
    if len(text) > MAX_PROMPT:
        raise ValueError("Prompt exceeds local bound")
    return text
