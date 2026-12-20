from app.features.retrieval.retriever import Passage, rank
from app.features.retrieval.service import search


def make_passages():
    return [
        Passage("synthetic:report", 1, "Sample label", "A12"),
        Passage("synthetic:report", 2, "Folder color", "violet"),
        Passage("synthetic:report", 3, "Review date", "2030-05-03"),
    ]


def test_fixed_query_returns_same_order():
    first = [p.reference for p in search("folder color", ["synthetic:report"], make_passages())]
    second = [p.reference for p in search("folder color", ["synthetic:report"], make_passages())]
    assert first == second == ["synthetic:report#L2"]


def test_unknown_query_matches_nothing():
    assert rank("xylophone", [Passage("synthetic:a", 1, "Sample label", "A12")]) == []
