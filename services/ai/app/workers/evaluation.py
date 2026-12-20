"""Runs the fixed synthetic evaluation as a bounded single-shot worker job."""

from app.features.evaluation.evaluator import run_cases
from app.llm.providers.base import LanguageProvider


async def run_once(provider: LanguageProvider, timeout: float) -> dict[str, int]:
    return await run_cases(provider, timeout, cases=1)
