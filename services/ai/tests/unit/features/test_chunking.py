import pytest

from app.features.retrieval.knowledge.chunking import chunk_text


def test_offsets():
    text = "abcdefghi"
    chunks = chunk_text(text, 4, 1)
    assert [c.text for c in chunks] == ["abcd", "defg", "ghi"]
    assert all(text[c.start:c.end] == c.text for c in chunks)

def test_invalid_overlap():
    with pytest.raises(ValueError):
        chunk_text("abc", 2, 2)
