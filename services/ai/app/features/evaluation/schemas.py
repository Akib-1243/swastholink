from typing import Literal

from pydantic import BaseModel, ConfigDict, Field


class EvaluationRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")
    fixture: Literal["synthetic-source-check"]


class ProviderEvidence(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    sources: list[str] = Field(min_length=1, max_length=1)


class EvaluationResult(BaseModel):
    mode: Literal["synthetic"]
    result: Literal["passed"]
    sources: list[Literal["synthetic:alpha"]] = Field(min_length=1, max_length=1)
