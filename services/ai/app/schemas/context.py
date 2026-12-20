"""The bounded source material a caller may send for one task."""

from pydantic import BaseModel, ConfigDict, Field

MAX_SOURCES = 8


class Source(BaseModel):
    model_config = ConfigDict(extra="forbid", frozen=True)
    source_id: str = Field(min_length=1, max_length=64)
    content: str = Field(max_length=12000)


class TaskContext(BaseModel):
    model_config = ConfigDict(extra="forbid")
    sources: list[Source] = Field(max_length=MAX_SOURCES)
