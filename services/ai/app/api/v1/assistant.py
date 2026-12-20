"""API-layer types for assistant requests and replies."""

from typing import Literal

from pydantic import BaseModel, ConfigDict, Field


class AssistantMessageRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    fixture: Literal["complete", "incomplete", "conflict", "untrusted"]
    field: Literal["Sample label", "Folder color", "Review date"] = "Sample label"
    conversation_id: str | None = Field(default=None, max_length=36)


class AssistantReply(BaseModel):
    model_config = ConfigDict(extra="forbid")
    status: Literal["supported", "missing", "conflict", "refused", "awaiting_review"]
    output: str = Field(max_length=1200)
    source_refs: list[str] = Field(default_factory=list, max_length=10)
    review_required: bool = True
