from app.llm.providers.base import GenerationRequest


class SyntheticProvider:
    """Deterministic adapter for the service integration fixture only."""

    async def generate(self, request: GenerationRequest) -> str:
        if request.model != "synthetic-source-check":
            raise ValueError("Unsupported synthetic fixture")
        return '{"sources":["synthetic:alpha"]}'
