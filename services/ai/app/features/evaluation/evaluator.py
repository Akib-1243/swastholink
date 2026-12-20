"""Runs the fixed synthetic evaluation cases against a supplied provider."""

from fastapi import HTTPException

from app.features.evaluation.schemas import EvaluationRequest
from app.features.evaluation.service import evaluate
from app.llm.providers.base import LanguageProvider


async def run_cases(
    provider: LanguageProvider, timeout: float, cases: int = 1
) -> dict[str, int]:
    if not 1 <= cases <= 20:
        raise ValueError("Invalid case count")
    passed = 0
    for _ in range(cases):
        try:
            await evaluate(EvaluationRequest(fixture="synthetic-source-check"), provider, timeout)
            passed += 1
        except HTTPException:
            pass
    return {"total": cases, "passed": passed, "failed": cases - passed}
