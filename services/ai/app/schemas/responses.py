"""Typed envelope for one processed task result."""

from typing import Literal
from uuid import UUID

from pydantic import BaseModel, ConfigDict, Field


class TaskEnvelope(BaseModel):
    model_config = ConfigDict(extra="forbid")
    request_id: UUID
    task: str = Field(min_length=1, max_length=64)
    mode: Literal["synthetic", "live"]
    model: str = Field(min_length=1, max_length=200)
    review_required: bool = True
    status: Literal["supported", "missing", "conflict", "refused", "awaiting_review"]
    output: str = Field(max_length=1200)
    source_refs: list[str] = Field(max_length=10)
