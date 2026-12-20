"""API-layer types for consent-filtered retrieval (re-exported from the feature)."""

from app.features.retrieval.schemas import (
    RetrievalRequest,
    RetrievalResponse,
    RetrievedPassage,
)

__all__ = ["RetrievalRequest", "RetrievalResponse", "RetrievedPassage"]
