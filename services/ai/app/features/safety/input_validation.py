import re

MAX_INPUT_CHARS = 8000
_CONTROL = re.compile(r"[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]")


def validate_input(text: str, max_chars: int = MAX_INPUT_CHARS) -> str:
    """Reject empty, oversized or control-character-laden input; return it trimmed."""
    if not isinstance(text, str):
        raise TypeError("Input must be text")
    if max_chars < 1:
        raise ValueError("Invalid length limit")
    cleaned = _CONTROL.sub(" ", text).strip()
    if not cleaned:
        raise ValueError("Input is empty")
    if len(cleaned) > max_chars:
        raise ValueError("Input exceeds the allowed length")
    return cleaned
