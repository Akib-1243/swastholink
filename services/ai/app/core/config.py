from typing import Literal

from pydantic import Field, SecretStr, model_validator
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    model_config = SettingsConfigDict(
        extra="ignore", populate_by_name=True, hide_input_in_errors=True
    )
    environment: Literal["local", "testing", "production"] = Field(
        default="production", validation_alias="AI_ENV"
    )
    release: str = Field(
        default="local",
        pattern=r"^(local|[a-f0-9]{40})$",
        validation_alias="RELEASE_SHA",
    )
    mode: Literal["disabled", "synthetic"] = Field(
        default="disabled", validation_alias="AI_MODE"
    )
    service_token: str = Field(
        default="", validation_alias="AI_SERVICE_TOKEN", repr=False, exclude=True
    )
    verified_model: str = Field(
        default="", validation_alias="AI_VERIFIED_OPENROUTER_MODEL"
    )
    openrouter_key: SecretStr = Field(
        default=SecretStr(""),
        validation_alias="OPENROUTER_API_KEY",
        repr=False,
        exclude=True,
    )
    ocr_tools: str = Field(default="", validation_alias="SWASTHOLINK_OCR_TOOLS")
    ocr_fixture_hashes: str = Field(
        default="", validation_alias="AI_OCR_SYNTHETIC_SHA256"
    )
    request_timeout: float = Field(
        default=20, gt=0, le=20, validation_alias="AI_REQUEST_TIMEOUT"
    )
    provider_timeout: float = Field(
        default=15, gt=0, le=15, validation_alias="AI_PROVIDER_TIMEOUT"
    )
    connect_timeout: float = Field(
        default=3, gt=0, le=3, validation_alias="AI_CONNECT_TIMEOUT"
    )
    max_concurrency: int = Field(
        default=2, ge=1, le=2, validation_alias="AI_MAX_CONCURRENCY"
    )
    rate_limit_per_minute: int = Field(
        default=120, ge=1, le=10_000, validation_alias="AI_RATE_LIMIT_PER_MINUTE"
    )

    @model_validator(mode="after")
    def validate_runtime(self) -> Settings:
        if not self.connect_timeout < self.provider_timeout < self.request_timeout:
            raise ValueError("Connect, provider and processing deadlines must increase")
        if self.environment == "production" and self.mode == "synthetic":
            raise ValueError("Synthetic processing is restricted to local/testing")
        if self.mode != "disabled" and not (
            32 <= len(self.service_token) <= 512
            and self.service_token.isascii()
            and self.service_token.isprintable()
            and " " not in self.service_token
        ):
            raise ValueError("AI processing requires a valid AI_SERVICE_TOKEN")
        if self.verified_model:
            from app.llm.providers.language_models.openrouter import FREE_MODELS

            if (
                self.environment != "local"
                or self.mode != "synthetic"
                or self.verified_model not in FREE_MODELS
                or not self.openrouter_key.get_secret_value()
                or self.openrouter_key.get_secret_value() == self.service_token
            ):
                raise ValueError(
                    "OpenRouter requires separate credentials and a verified local free model"
                )
        return self


settings = Settings()
