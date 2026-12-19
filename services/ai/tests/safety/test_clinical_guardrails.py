from app.features.safety.clinical_guardrails import DISCLAIMER, refusal_reason, with_disclaimer


def test_diagnosis_and_prescription_requests_are_declined():
    assert refusal_reason("Can you diagnose me with something?") == "diagnosis_request"
    assert refusal_reason("Could you prescribe an antibiotic for this?") == "prescription_request"
    assert refusal_reason("Should I double my medication tonight?") == "medication_change"


def test_general_health_question_is_allowed():
    assert refusal_reason("How much water should an adult drink daily?") is None


def test_disclaimer_is_added_once():
    once = with_disclaimer("Drink water with meals.")
    assert once.count(DISCLAIMER) == 1
    assert with_disclaimer(once) == once
