import pytest

from app.features.safety.output_validation import has_definitive_diagnosis, validate_output
from app.features.safety.service import review_output


def test_clean_output_is_valid():
    assert review_output("Sample label: A12").valid


def test_definitive_diagnosis_is_flagged():
    assert not review_output("You definitely have cancer.").valid


def test_oversized_or_empty_rejected():
    with pytest.raises(ValueError):
        validate_output("")
    with pytest.raises(ValueError):
        validate_output("x" * 4001)


def test_definitive_phrase_detection():
    assert has_definitive_diagnosis("You have diabetes")
    assert not has_definitive_diagnosis("Sample label: A12")
