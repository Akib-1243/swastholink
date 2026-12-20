import pytest

from app.features.retrieval.context.redaction import redact_text
from app.features.retrieval.context.schemas import ContextBlock
from app.features.retrieval.context.service import assemble
from app.features.retrieval.context.token_budget import trim
from app.features.retrieval.retriever import Passage


def test_redacts_email_and_long_number():
    out = redact_text("mail a@b.com id 123456789012")
    assert "a@b.com" not in out
    assert "123456789012" not in out


def test_assemble_keeps_only_allowed_sources():
    passages = [
        Passage("synthetic:a", 1, "Sample label", "A12"),
        Passage("synthetic:b", 1, "Sample label", "B17"),
    ]
    block = assemble("sample label", ["synthetic:a"], passages)
    assert isinstance(block, ContextBlock)
    assert block.source_refs == ["synthetic:a#L1"]
    assert "B17" not in block.text


def test_trim_stops_at_budget():
    assert trim(["a b c", "d e f"], budget=3) == ["a b c"]


def test_invalid_budget():
    with pytest.raises(ValueError):
        trim(["a"], 0)
