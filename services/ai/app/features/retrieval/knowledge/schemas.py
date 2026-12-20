"""Bounded request and response types for curated knowledge indexing."""

from pydantic import BaseModel, ConfigDict, Field


class KnowledgeDocumentRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    source_id: str = Field(min_length=1, max_length=64)
    text: str = Field(min_length=1, max_length=12000)
    approved: bool = False


class KnowledgeDocumentResponse(BaseModel):
    model_config = ConfigDict(extra="forbid")
    source_id: str
    version: int = Field(ge=1)
    chunks: int = Field(ge=0)
    approved: bool
