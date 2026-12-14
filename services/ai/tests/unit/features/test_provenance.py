import pytest

from app.features.retrieval.provenance.citations import verify_citations


def test_verified_sources():
    assert verify_citations(["a", "a"], {"a"}) == ("a",)

def test_unknown_source():
    with pytest.raises(ValueError):
        verify_citations(["b"], {"a"})
