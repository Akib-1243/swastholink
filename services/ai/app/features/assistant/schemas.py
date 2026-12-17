"""The synthetic workflow never accepts user text or source identifiers."""

from typing import Literal
from uuid import UUID

from pydantic import BaseModel, ConfigDict, Field


class Scenario(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    purpose: Literal["synthetic_review"]
    fixture: Literal["complete", "incomplete", "conflict", "untrusted"]
    field: Literal["Sample label", "Folder color", "Review date"] = "Sample label"


class Result(BaseModel):
    model_config = ConfigDict(extra="forbid")
    request_id: UUID
    task: str
    mode: Literal["synthetic"] = "synthetic"
    model: Literal[
        "synthetic-v1",
        "liquid/lfm-3-1.7b:free",
        "nvidia/nemotron-3.5-super-vl:free",
        "z-ai/glm-5.3:free",
    ] = "synthetic-v1"
    review_required: Literal[True] = True
    status: Literal["supported", "missing", "conflict", "refused", "awaiting_review"]
    output: str = Field(max_length=1200)
    source_refs: list[str] = Field(max_length=10)
    vector: list[float] | None = None
    execution_id: UUID | None = None
