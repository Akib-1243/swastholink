"""Protocol for speech adapters. No speech feature is enabled in this deployment."""

from typing import Protocol

from pydantic import BaseModel, ConfigDict, Field


class SpeechRequest(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    model: str = Field(min_length=1, max_length=200)
    audio: bytes = Field(max_length=5 * 1024 * 1024, repr=False)


class SpeechResponse(BaseModel):
    model_config = ConfigDict(extra="forbid")
    text: str = Field(max_length=12000)


class SpeechProvider(Protocol):
    async def transcribe(self, request: SpeechRequest) -> SpeechResponse: ...
