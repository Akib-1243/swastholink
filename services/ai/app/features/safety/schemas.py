from enum import StrEnum

from pydantic import BaseModel, ConfigDict, Field


class RiskLevel(StrEnum):
    LOW = "low"
    MODERATE = "moderate"
    HIGH = "high"


class SafetyAssessment(BaseModel):
    """Result of checking one user-supplied message before any model sees it."""

    model_config = ConfigDict(extra="forbid", frozen=True)
    allowed: bool
    risk: RiskLevel
    reasons: tuple[str, ...] = ()
    redacted_text: str = Field(default="", max_length=8000)
    requires_human_review: bool = False
    advisory: str = ""


class OutputAssessment(BaseModel):
    """Result of checking a draft answer before it is shown."""

    model_config = ConfigDict(extra="forbid", frozen=True)
    valid: bool
    reasons: tuple[str, ...] = ()
    requires_human_review: bool = False
