from collections.abc import Sequence

from app.features.safety.escalation import plan_escalation
from app.features.safety.hallucination_detection import unsupported_sentences
from app.features.safety.human_review import requires_human_review
from app.features.safety.input_validation import validate_input
from app.features.safety.output_validation import has_definitive_diagnosis, validate_output
from app.features.safety.policy_engine import evaluate_input
from app.features.safety.privacy import redact
from app.features.safety.schemas import OutputAssessment, RiskLevel, SafetyAssessment


def assess_input(text: str, max_chars: int = 8000) -> SafetyAssessment:
    """Validate, redact, classify and police a message before it reaches a model.

    Nothing here is routed yet: the running service is synthetic-only. Treat the
    result as the baseline policy a caller must apply, not as a guarantee.
    """
    cleaned = validate_input(text, max_chars=max_chars)
    risk, injection, refusal = evaluate_input(cleaned)
    reasons = injection + ((refusal,) if refusal else ())
    return SafetyAssessment(
        allowed=not reasons,
        risk=risk,
        reasons=reasons,
        redacted_text=redact(cleaned),
        requires_human_review=requires_human_review(
            risk, injection_detected=bool(injection)
        ),
        advisory=plan_escalation(risk).message,
    )


def review_output(answer: str, sources: Sequence[str] = ()) -> OutputAssessment:
    """Check a draft answer for length, definitive diagnoses and ungrounded sentences."""
    try:
        cleaned = validate_output(answer)
    except ValueError:
        return OutputAssessment(valid=False, reasons=("invalid_output",))
    reasons: list[str] = []
    if has_definitive_diagnosis(cleaned):
        reasons.append("definitive_diagnosis")
    if sources and unsupported_sentences(cleaned, sources):
        reasons.append("ungrounded_sentence")
    return OutputAssessment(
        valid=not reasons,
        reasons=tuple(reasons),
        requires_human_review=requires_human_review(
            RiskLevel.LOW, grounded="ungrounded_sentence" not in reasons
        ),
    )
