"""Bounded ingestion of one knowledge document: validate, version and index."""

from app.features.retrieval.knowledge.document_validation import validate_document
from app.features.retrieval.knowledge.indexing import index
from app.features.retrieval.knowledge.repository import KnowledgeDocument, KnowledgeRepository
from app.features.retrieval.knowledge.versioning import next_version


def ingest(
    repository: KnowledgeRepository, source_id: str, text: str, approved: bool = False
) -> dict:
    clean = validate_document(source_id, text)
    versions = [d.version for d in repository.versions(source_id)]
    version = next_version(versions)
    chunks = index(clean)
    repository.save(
        KnowledgeDocument(source_id=source_id, version=version, text=clean, approved=approved)
    )
    return {"source_id": source_id, "version": version, "chunks": len(chunks), "approved": approved}
