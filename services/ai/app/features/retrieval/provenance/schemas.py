"""Bounded provenance records for one processed result."""

from pydantic import BaseModel, ConfigDict, Field


class ProvenanceRecord(BaseModel):
    model_config = ConfigDict(extra="forbid")
    request_id: str = Field(max_length=36)
    model: str = Field(min_length=1, max_length=200)
    source_refs: list[str] = Field(default_factory=list, max_length=10)


class CitationCheck(BaseModel):
    model_config = ConfigDict(extra="forbid")
    verified: bool
    source_refs: list[str] = Field(default_factory=list, max_length=10)
