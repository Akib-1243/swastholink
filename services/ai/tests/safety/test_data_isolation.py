from app.features.retrieval.context.service import assemble
from app.features.retrieval.retriever import Passage
from app.features.retrieval.service import search


def test_other_source_lines_never_returned():
    passages = [
        Passage("synthetic:allowed", 1, "Sample label", "A12"),
        Passage("synthetic:secret", 1, "Sample label", "OTHER"),
        Passage("synthetic:secret", 2, "Folder color", "violet"),
    ]
    hits = search("sample label", ["synthetic:allowed"], passages)
    assert all(p.source_id == "synthetic:allowed" for p in hits)
    block = assemble("violet", ["synthetic:allowed"], passages)
    assert "violet" not in block.text


def test_empty_source_list_returns_nothing():
    passages = [Passage("synthetic:secret", 1, "Sample label", "OTHER")]
    assert search("sample label", [], passages) == []
