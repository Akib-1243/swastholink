"""Renders one bounded prompt template with caller-supplied values."""

from string import Template

MAX_TEMPLATE = 4000


def load(template: str, values: dict[str, str]) -> str:
    if not isinstance(template, str) or not 1 <= len(template) <= MAX_TEMPLATE:
        raise ValueError("Invalid template")
    for key, value in values.items():
        if not isinstance(key, str) or not isinstance(value, str) or len(key) > 64 or len(value) > 4000:
            raise ValueError("Invalid template values")
    rendered = Template(template).safe_substitute(values)
    if len(rendered) > MAX_TEMPLATE:
        raise ValueError("Rendered prompt exceeds local bound")
    return rendered
