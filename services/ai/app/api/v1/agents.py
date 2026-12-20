"""API-layer types for bounded agent and workflow runs."""

from typing import Literal
from uuid import UUID

from pydantic import BaseModel, ConfigDict, Field


class AgentRunRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    purpose: Literal["synthetic_review"]
    fixture: Literal["complete", "incomplete", "conflict", "untrusted"]
    task: Literal["agents", "workflows"] = "agents"


class AgentRunResult(BaseModel):
    model_config = ConfigDict(extra="forbid")
    execution_id: UUID
    task: str = Field(max_length=64)
    status: Literal["supported", "missing", "conflict", "refused", "awaiting_review"]
    output: str = Field(max_length=1200)
    source_refs: list[str] = Field(default_factory=list, max_length=10)
    review_required: bool = True
