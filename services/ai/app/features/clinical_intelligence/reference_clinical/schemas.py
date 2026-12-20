"""Bounded types for draft clinical summaries that a clinician must review."""

from pydantic import BaseModel, ConfigDict, Field


class SummaryLine(BaseModel):
    model_config = ConfigDict(extra="forbid")
    text: str = Field(min_length=1, max_length=300)
    source_refs: list[str] = Field(default_factory=list, max_length=5)


class ClinicalDraft(BaseModel):
    model_config = ConfigDict(extra="forbid")
    lines: list[SummaryLine] = Field(max_length=20)
    review_required: bool = True
