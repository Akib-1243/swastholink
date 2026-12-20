"""API-layer types for bounded document-analysis requests."""

from typing import Literal

from pydantic import BaseModel, ConfigDict, Field


class DocumentAnalysisRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    fixture: Literal["complete", "incomplete", "conflict", "untrusted"]
    field: Literal["Sample label", "Folder color", "Review date"] = "Sample label"


class DocumentAnalysisResult(BaseModel):
    model_config = ConfigDict(extra="forbid")
    mode: Literal["synthetic"] = "synthetic"
    status: Literal["supported", "missing", "conflict", "refused", "awaiting_review"]
    output: str = Field(max_length=1200)
    source_refs: list[str] = Field(default_factory=list, max_length=10)
