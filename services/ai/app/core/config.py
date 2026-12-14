from typing import Literal

from pydantic import Field
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    model_config = SettingsConfigDict(extra="ignore", populate_by_name=True)
    environment: Literal["local", "testing", "production"] = Field(default="production", validation_alias="AI_ENV")
    service_token: str = Field(default="", validation_alias="AI_SERVICE_TOKEN", repr=False)
    request_timeout: float = Field(default=30, gt=0, le=300, validation_alias="AI_REQUEST_TIMEOUT")
    max_concurrency: int = Field(default=8, ge=1, le=128, validation_alias="AI_MAX_CONCURRENCY")

settings = Settings()
