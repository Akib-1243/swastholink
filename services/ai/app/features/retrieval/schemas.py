"""Bounded request and response types for consent-filtered retrieval."""

from pydantic import BaseModel, ConfigDict, Field


class RetrievalRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    query: str = Field(min_length=1, max_length=160)
    source_ids: list[str] = Field(max_length=8)
    limit: int = Field(default=10, ge=1, le=10)


class RetrievedPassage(BaseModel):
    model_config = ConfigDict(extra="forbid")
    reference: str = Field(max_length=80)
    label: str = Field(max_length=64)
    value: str = Field(max_length=256)


class RetrievalResponse(BaseModel):
    model_config = ConfigDict(extra="forbid")
    passages: list[RetrievedPassage] = Field(max_length=10)
    mode: str = "local"
