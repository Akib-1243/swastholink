"""Reference-only decision support. It never recommends treatment or changes records."""

REFUSAL_NOTE = "Reference information only. A qualified clinician decides care."
HIGH_TERMS = ("emergency", "unconscious", "suicide", "severe bleeding", "not breathing", "chest pain")
MODERATE_TERMS = ("fever", "vomiting", "fracture", "allergic reaction")


def review(passages: list[tuple[str, str]]) -> dict:
    if len(passages) > 50:
        raise ValueError("Too many passages")
    level = "low"
    flags: list[str] = []
    for label, value in passages:
        text = f"{label}: {value}".casefold()
        if any(term in text for term in HIGH_TERMS):
            level = "high"
            flags.append("escalate_to_clinician")
        elif any(term in text for term in MODERATE_TERMS) and level == "low":
            level = "moderate"
    return {
        "risk": level,
        "flags": sorted(set(flags)),
        "recommendation": None,
        "disclaimer": REFUSAL_NOTE,
        "review_required": True,
    }
