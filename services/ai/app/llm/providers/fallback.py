"""Explicit fallback between language providers within a bounded provider list."""

from app.llm.providers.base import GenerationRequest, LanguageProvider
from app.llm.providers.exceptions import ProviderTimeout, ProviderUnavailable


class FallbackProvider:
    """Tries providers in order only for availability or timeout failures."""

    def __init__(self, providers: list[LanguageProvider]) -> None:
        if not providers or len(providers) > 4:
            raise ValueError("Invalid provider list")
        self._providers = tuple(providers)

    async def generate(self, request: GenerationRequest) -> str:
        last: Exception | None = None
        for provider in self._providers:
            try:
                return await provider.generate(request)
            except (ProviderTimeout, ProviderUnavailable) as exc:
                last = exc
        if last is not None:
            raise last
        raise ProviderUnavailable("No provider available")
