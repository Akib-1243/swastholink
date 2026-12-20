"""Feature-local router for curated knowledge documents, mounted by the API layer."""

from fastapi import APIRouter

from app.features.retrieval.knowledge.schemas import (
    KnowledgeDocumentRequest,
    KnowledgeDocumentResponse,
)
from app.features.retrieval.knowledge.service import approved_sources, ingest_document

router = APIRouter()


@router.get("/knowledge/documents")
async def list_documents() -> dict:
    return {"approved": approved_sources()}


@router.post("/knowledge/documents", response_model=KnowledgeDocumentResponse, status_code=201)
async def create_document(payload: KnowledgeDocumentRequest) -> KnowledgeDocumentResponse:
    return KnowledgeDocumentResponse(**ingest_document(payload.source_id, payload.text, payload.approved))
