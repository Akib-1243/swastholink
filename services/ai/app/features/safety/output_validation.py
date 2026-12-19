import re

MAX_OUTPUT_CHARS = 4000
_CONTROL = re.compile(r"[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]")
DEFINITIVE_DIAGNOSIS = re.compile(
    r"\byou (definitely|certainly|clearly) have\b"
    r"|\byou have (cancer|diabetes|hiv|aids|tuberculosis|hepatitis|covid-19|dengue)\b"
    r"|\byou (are|'re) (definitely |certainly )?(suffering from|diagnosed with)\b",
    re.IGNORECASE,
)


def validate_output(text: str, max_chars: int = MAX_OUTPUT_CHARS) -> str:
    """Reject empty, oversized or control-character-laden output; return it trimmed."""
    if not isinstance(text, str):
        raise TypeError("Output must be text")
    cleaned = _CONTROL.sub(" ", text).strip()
    if not cleaned:
        raise ValueError("Output is empty")
    if len(cleaned) > max_chars:
        raise ValueError("Output exceeds the allowed length")
    return cleaned


def has_definitive_diagnosis(text: str) -> bool:
    """True when the text tells a person they have a named condition."""
    return DEFINITIVE_DIAGNOSIS.search(text) is not None
