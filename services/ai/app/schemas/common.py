"""Shared bounded value types for the private AI operations."""

from typing import Literal

from pydantic import BaseModel, ConfigDict, Field

Mode = Literal["synthetic", "live"]


class RequestContext(BaseModel):
    model_config = ConfigDict(extra="forbid")
    request_id: str = Field(min_length=36, max_length=36)
    purpose: str = Field(min_length=1, max_length=64)
