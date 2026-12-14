import asyncio

import httpx
from fastapi import HTTPException

from app.features.evaluation.schemas import (
    EvaluationRequest,
    EvaluationResult,
    ProviderEvidence,
)
from app.features.retrieval.provenance.citations import verify_citations
from app.llm.providers.base import GenerationRequest, LanguageProvider


async def evaluate(
    payload: EvaluationRequest, provider: LanguageProvider, timeout: float
) -> EvaluationResult:
    request = GenerationRequest(
        model=payload.fixture,
        prompt="Return the source of violet. synthetic:alpha = violet, synthetic:beta = green.",
        max_output_tokens=32,
    )
    try:
        async with asyncio.timeout(timeout):
            raw = await provider.generate(request)
    except httpx.TimeoutException as exc:
        raise HTTPException(504) from exc
    except httpx.HTTPError as exc:
        raise HTTPException(503) from exc

    try:
        if not isinstance(raw, str) or len(raw) > 1024:
            raise ValueError("Invalid provider result")
        evidence = ProviderEvidence.model_validate_json(raw)
        verified = verify_citations(
            evidence.sources, {"synthetic:alpha", "synthetic:beta"}
        )
        return EvaluationResult.model_validate(
            {"mode": "synthetic", "result": "passed", "sources": verified}
        )
    except ValueError as exc:
        raise HTTPException(502) from exc
