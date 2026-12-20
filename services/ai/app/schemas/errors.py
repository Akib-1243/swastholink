"""Structured problem details returned by the private service."""

from pydantic import BaseModel, ConfigDict, Field


class Problem(BaseModel):
    model_config = ConfigDict(extra="forbid")
    type: str = Field(min_length=1, max_length=200)
    title: str = Field(min_length=1, max_length=200)
    status: int = Field(ge=400, le=599)
    request_id: str = Field(max_length=64)
