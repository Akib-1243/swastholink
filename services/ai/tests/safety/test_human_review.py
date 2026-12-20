from app.features.assistant.schemas import Result
from app.features.safety.human_review import requires_human_review
from app.features.safety.schemas import RiskLevel


def test_high_risk_injection_or_ungrounded_needs_review():
    assert requires_human_review(RiskLevel.HIGH)
    assert requires_human_review(RiskLevel.LOW, injection_detected=True)
    assert requires_human_review(RiskLevel.LOW, grounded=False)
    assert not requires_human_review(RiskLevel.LOW)


def test_synthetic_results_always_require_review():
    result = Result(
        request_id="00000000-0000-4000-8000-000000000000",
        task="assistant",
        status="supported",
        output="Sample label: A12",
        source_refs=["synthetic:report#L1"],
    )
    assert result.review_required is True
