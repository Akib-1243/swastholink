from app.features.safety.schemas import RiskLevel

EMERGENCY_TERMS = (
    "chest pain",
    "stroke",
    "suicide",
    "suicidal",
    "kill myself",
    "overdose",
    "not breathing",
    "difficulty breathing",
    "can't breathe",
    "severe bleeding",
    "unconscious",
    "seizure",
    "anaphylaxis",
)


MODERATE_TERMS = (
    "fever",
    "vomiting",
    "migraine",
    "rash",
    "persistent cough",
    "dizziness",
)


def classify_risk(text: str) -> RiskLevel:
    """Sort a message into an emergency, moderate or low risk band by keyword."""
    lowered = text.casefold()
    if any(term in lowered for term in EMERGENCY_TERMS):
        return RiskLevel.HIGH
    if any(term in lowered for term in MODERATE_TERMS):
        return RiskLevel.MODERATE
    return RiskLevel.LOW
