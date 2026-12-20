"""Protocol for vision adapters. No vision feature is enabled in this deployment."""

from typing import Protocol

from pydantic import BaseModel, ConfigDict, Field


class VisionRequest(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    model: str = Field(min_length=1, max_length=200)
    prompt: str = Field(min_length=1, max_length=2000, repr=False)
    image: bytes = Field(max_length=5 * 1024 * 1024, repr=False)


class VisionResponse(BaseModel):
    model_config = ConfigDict(extra="forbid")
    text: str = Field(max_length=12000)


class VisionProvider(Protocol):
    async def analyze(self, request: VisionRequest) -> VisionResponse: ...
