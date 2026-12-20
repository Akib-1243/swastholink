import pytest

from app.features.retrieval.knowledge.ingestion import ingest
from app.features.retrieval.knowledge.repository import KnowledgeDocument, KnowledgeRepository
from app.features.retrieval.knowledge.service import approved_sources, ingest_document, reset


def test_ingest_twice_creates_versions():
    repo = KnowledgeRepository()
    first = ingest(repo, "synthetic:glossary", "Sample label: A12", approved=True)
    second = ingest(repo, "synthetic:glossary", "Sample label: A17", approved=False)
    assert first["version"] == 1 and second["version"] == 2
    assert len(repo.versions("synthetic:glossary")) == 2


def test_duplicate_version_rejected():
    repo = KnowledgeRepository()
    repo.save(KnowledgeDocument("synthetic:glossary", 1, "Sample label: A12"))
    with pytest.raises(ValueError):
        repo.save(KnowledgeDocument("synthetic:glossary", 1, "Sample label: A17"))


def test_service_facade_lists_only_approved_sources():
    reset()
    ingest_document("synthetic:glossary", "Sample label: A12", approved=True)
    ingest_document("synthetic:pending", "Sample label: B17")
    assert approved_sources() == ["synthetic:glossary"]
    reset()
