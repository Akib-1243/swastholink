"""Base protocol for language-model adapters (see app.llm.providers.base)."""

from app.llm.providers.base import GenerationRequest, LanguageProvider

__all__ = ["GenerationRequest", "LanguageProvider"]
