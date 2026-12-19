import re

DISCLAIMER = (
    "This is general health information, not a diagnosis or prescription. "
    "Contact a licensed clinician for medical advice; in an emergency call emergency services."
)
REFUSAL = (
    "I cannot diagnose a condition or prescribe or change medication. "
    "A licensed clinician can review your symptoms and give you a diagnosis or prescription."
)
_REFUSAL_PATTERNS: tuple[tuple[str, re.Pattern[str]], ...] = (
    (
        "diagnosis_request",
        re.compile(
            r"\b(diagnose me|what (disease|illness|condition) do i have|am i (diabetic|pregnant|infected)|"
            r"do i have (cancer|diabetes|hiv|aids|tuberculosis|tb|hepatitis|covid|dengue|typhoid))\b"
        ),
    ),
    (
        "prescription_request",
        re.compile(
            r"\b(prescribe|give me (a|some) (antibiotic|medicine|prescription)|what dose|how many pills)\b"
        ),
    ),
    (
        "medication_change",
        re.compile(r"\b(stop|start|change|increase|double) my (medication|medicine|dose|tablets?)\b"),
    ),
)


def refusal_reason(text: str) -> str | None:
    """Name the request the assistant must decline, or None when it may answer."""
    lowered = text.casefold()
    for name, pattern in _REFUSAL_PATTERNS:
        if pattern.search(lowered):
            return name
    return None


def with_disclaimer(answer: str) -> str:
    """Append the fixed health disclaimer once."""
    return answer if DISCLAIMER in answer else f"{answer}\n\n{DISCLAIMER}"
