import pytest

from app.features.clinical_intelligence.reference_clinical.summarization import summarize
from app.features.clinical_intelligence.reference_clinical.validation import validate_draft
from app.features.retrieval.retriever import Passage


def test_summary_cites_each_line_and_requires_review():
    text = summarize([Passage("synthetic:report", 1, "Sample label", "A12")])
    assert "Draft for clinician review" in text
    assert "synthetic:report#L1" in text


def test_validation_flags_unverified_citation():
    reasons = validate_draft("Draft text", {"a#L1"}, ["unknown#L9"])
    assert "unverified_citation" in reasons


def test_empty_draft_is_invalid():
    assert validate_draft("", set(), []) == ["invalid_output"]


def test_summarize_requires_passages():
    with pytest.raises(ValueError):
        summarize([])
