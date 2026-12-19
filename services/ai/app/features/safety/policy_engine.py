from app.features.safety.clinical_guardrails import refusal_reason
from app.features.safety.prompt_injection import detect_prompt_injection
from app.features.safety.risk_classification import classify_risk
from app.features.safety.schemas import RiskLevel


def evaluate_input(text: str) -> tuple[RiskLevel, tuple[str, ...], str | None]:
    """Pure policy: (risk level, injection pattern names, refusal reason or None)."""
    return classify_risk(text), detect_prompt_injection(text), refusal_reason(text)
