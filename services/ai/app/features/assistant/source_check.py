"""Verify only server-defined fictional values. Never send a user message or OCR text."""

import asyncio
import json

import httpx
from fastapi import HTTPException
from pydantic import BaseModel, ConfigDict, Field

from app.features.assistant.scenarios import GLOSSARY, SOURCES, run
from app.features.assistant.schemas import Result, Scenario
from app.llm.providers.base import GenerationRequest
from app.llm.providers.language_models.openrouter import FreeOpenRouter


class CheckedAnswer(BaseModel):
    model_config = ConfigDict(extra="forbid", strict=True)
    status: str
    value: str | None = Field(max_length=128)
    sources: list[str] = Field(max_length=3)


async def verify_example(
    checker: FreeOpenRouter, scenario: Scenario, result: Result, timeout: float
) -> Result:
    if result.task not in {"assistant", "knowledge", "explain_report"}:
        raise ValueError("Unsupported verification task")
    if result.status == "refused":
        return result
    glossary = result.task == "knowledge"
    name = "synthetic:glossary" if glossary else "synthetic:report"
    text = GLOSSARY if glossary else SOURCES[scenario.fixture]
    sources = {f"{name}#L{i}": line for i, line in enumerate(text.splitlines(), 1)}
    expected = (
        run("assistant", scenario, str(result.request_id))
        if result.task == "explain_report"
        else result
    )
    query = GenerationRequest(
        model=checker.model,
        max_output_tokens=128,
        prompt=(
            "Use only these fictional sources. Return status supported and copy the requested value exactly, citing its source ID. "
            "For missing fields use missing and no sources. For conflicting fields use conflict and both IDs. "
            "Use null value unless supported. Return JSON with status, value, sources.\n"
            + json.dumps({"field": scenario.field, "sources": sources})
        ),
    )
    try:
        async with asyncio.timeout(timeout):
            await checker.check_catalog()
            raw = await checker.generate(query)
        answer = CheckedAnswer.model_validate_json(raw)
        if (
            answer.status != expected.status
            or answer.value
            != (expected.output if expected.status == "supported" else None)
            or sorted(answer.sources) != sorted(expected.source_refs)
        ):
            raise ValueError("Evidence mismatch")
    except TimeoutError, httpx.TimeoutException:
        raise HTTPException(504) from None
    except httpx.HTTPError:
        raise HTTPException(503) from None
    except ValueError:
        raise HTTPException(502) from None
    return Result.model_validate({**result.model_dump(), "model": checker.model})
