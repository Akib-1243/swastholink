from app.llm.providers.base import LanguageProvider


class ProviderRegistry:
    def __init__(self) -> None:
        self._providers: dict[str, LanguageProvider] = {}

    def register(self, name: str, provider: LanguageProvider) -> None:
        if not name or name in self._providers:
            raise ValueError("Invalid or duplicate provider")
        self._providers[name] = provider

    def resolve(self, name: str) -> LanguageProvider:
        if name not in self._providers:
            raise LookupError("Provider unavailable")
        return self._providers[name]
