"""Bounded schema for an assembled context block."""

from pydantic import BaseModel, ConfigDict, Field


class ContextBlock(BaseModel):
    model_config = ConfigDict(extra="forbid")
    text: str = Field(max_length=6000)
    source_refs: list[str] = Field(default_factory=list, max_length=10)
    redacted: bool = False
