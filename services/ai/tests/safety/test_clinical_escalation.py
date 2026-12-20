from app.features.clinical_intelligence.reference_clinical.decision_support import review
from app.features.safety.escalation import plan_escalation
from app.features.safety.risk_classification import classify_risk
from app.features.safety.schemas import RiskLevel


def test_emergency_terms_are_high_risk():
    assert classify_risk("Patient has chest pain") is RiskLevel.HIGH
    assert classify_risk("Sample label: A12") is RiskLevel.LOW


def test_escalation_points_to_emergency_care():
    plan = plan_escalation(RiskLevel.HIGH)
    assert plan.urgency == "emergency"
    assert "emergency" in plan.message.lower()


def test_decision_support_escalates_and_never_recommends():
    out = review([("Note", "unconscious after fall")])
    assert out["risk"] == "high"
    assert out["recommendation"] is None
