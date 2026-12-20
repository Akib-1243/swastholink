"""Protocol for embedding adapters. No adapter is enabled in this deployment."""

from typing import Protocol

from pydantic import BaseModel, ConfigDict, Field


class EmbeddingRequest(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    model: str = Field(min_length=1, max_length=200)
    input: str = Field(min_length=1, max_length=12000, repr=False)


class EmbeddingResponse(BaseModel):
    model_config = ConfigDict(extra="forbid")
    model: str = Field(min_length=1, max_length=200)
    vector: list[float] = Field(min_length=1, max_length=4096)


class EmbeddingProvider(Protocol):
    async def embed(self, request: EmbeddingRequest) -> EmbeddingResponse: ...
