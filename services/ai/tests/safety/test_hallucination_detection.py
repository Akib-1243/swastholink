from app.features.clinical_intelligence.reference_clinical.validation import validate_draft
from app.features.safety.hallucination_detection import unsupported_sentences


def test_sentence_without_source_words_is_flagged():
    flagged = unsupported_sentences("Patient takes insulin daily.", ["Sample label: A12"])
    assert flagged == ("Patient takes insulin daily.",)


def test_sentence_sharing_source_words_passes():
    assert unsupported_sentences("Folder color: violet.", ["Folder color: violet"]) == ()


def test_clinical_draft_rejects_definitive_diagnosis():
    reasons = validate_draft("You definitely have cancer.", set(), [])
    assert "definitive_diagnosis" in reasons
