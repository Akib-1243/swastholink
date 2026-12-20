from app.features.clinical_intelligence.reference_clinical.decision_support import review


def test_high_risk_term_escalates_without_recommendation():
    out = review([("Note", "patient reports severe bleeding")])
    assert out["risk"] == "high"
    assert "escalate_to_clinician" in out["flags"]
    assert out["recommendation"] is None
    assert out["review_required"] is True


def test_low_risk_stays_reference_only():
    out = review([("Sample label", "A12")])
    assert out["risk"] == "low"
    assert out["recommendation"] is None
