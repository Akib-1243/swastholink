from typing import Protocol

from pydantic import BaseModel, ConfigDict, Field


class GenerationRequest(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    model: str = Field(min_length=1, max_length=200)
    prompt: str = Field(min_length=1, max_length=100000, repr=False)
    max_output_tokens: int = Field(ge=1, le=32768)

class LanguageProvider(Protocol):
    async def generate(self, request: GenerationRequest) -> str: ...
