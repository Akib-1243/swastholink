from app.features.safety.schemas import RiskLevel


def requires_human_review(
    risk: RiskLevel, *, injection_detected: bool = False, grounded: bool = True
) -> bool:
    """High-risk, injected or ungrounded content must be seen by a person before it is trusted."""
    return risk is RiskLevel.HIGH or injection_detected or not grounded
