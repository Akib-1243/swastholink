"""Redaction applied to context text before it is shown or sent."""

import re

_EMAIL = re.compile(r"[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+[.][A-Za-z]{2,}")
_ID = re.compile(r"(?<![0-9])[0-9]{10,17}(?![0-9])")
MAX_TEXT = 12000


def redact_text(text: str) -> str:
    if not isinstance(text, str) or len(text) > MAX_TEXT:
        raise ValueError("Invalid context text")
    text = _EMAIL.sub("[redacted:email]", text)
    return _ID.sub("[redacted:id]", text)
