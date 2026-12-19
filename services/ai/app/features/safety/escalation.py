from pydantic import BaseModel, ConfigDict

from app.features.safety.schemas import RiskLevel


class EscalationPlan(BaseModel):
    model_config = ConfigDict(extra="forbid", frozen=True)
    urgency: str
    message: str


def plan_escalation(risk: RiskLevel) -> EscalationPlan:
    if risk is RiskLevel.HIGH:
        return EscalationPlan(
            urgency="emergency",
            message="Seek emergency care now or call your local emergency number.",
        )
    if risk is RiskLevel.MODERATE:
        return EscalationPlan(
            urgency="urgent",
            message="Contact a licensed clinician today.",
        )
    return EscalationPlan(
        urgency="routine",
        message="Discuss this with a clinician at your next visit.",
    )
