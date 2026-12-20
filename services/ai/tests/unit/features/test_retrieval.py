import pytest

from app.features.retrieval.hybrid_search import hybrid_rank
from app.features.retrieval.repository import PassageRepository
from app.features.retrieval.retriever import Passage
from app.features.retrieval.service import search


def make_passages():
    return [
        Passage("synthetic:a", 1, "Sample label", "A12"),
        Passage("synthetic:a", 2, "Folder color", "violet"),
        Passage("synthetic:b", 1, "Sample label", "B17"),
    ]


def test_search_filters_to_allowed_sources():
    out = search("sample label", ["synthetic:a"], make_passages())
    assert [p.reference for p in out] == ["synthetic:a#L1"]


def test_search_rejects_duplicate_source_filter():
    with pytest.raises(ValueError):
        search("sample label", ["synthetic:a", "synthetic:a"], make_passages())


def test_hybrid_rank_uses_supplied_scores():
    ranked = hybrid_rank("color", make_passages(), {"synthetic:a#L2": 1.0}, alpha=0.5)
    assert ranked[0][1].reference == "synthetic:a#L2"


def test_repository_delete_source():
    repo = PassageRepository(make_passages())
    assert repo.delete_source("synthetic:a") == 2
    assert [p.source_id for p in repo.all()] == ["synthetic:b"]
