from collections import OrderedDict
from time import monotonic
from typing import Literal
from uuid import UUID, uuid4

from fastapi import APIRouter, Depends, HTTPException, Request
from fastapi.security import HTTPBearer
from pydantic import BaseModel, ConfigDict

from app.api.v1.evaluations import ProcessingRoute
from app.features.assistant.scenarios import run
from app.features.assistant.schemas import Result, Scenario
from app.features.assistant.source_check import verify_example

router = APIRouter(route_class=ProcessingRoute, dependencies=[Depends(HTTPBearer())])
PATHS = {
    "assistant": "/assistant/messages",
    "explain_report": "/assistant/explain-report",
    "agents": "/agents/runs",
    "clinical_intelligence": "/clinical-intelligence/clinical-summary",
    "operational_intelligence": "/operational-intelligence/summarize",
    "population_health": "/population-health/aggregate-insights",
    "knowledge": "/knowledge/search",
    "retrieval": "/retrieval/search",
    "embeddings": "/embeddings/embed",
    "documents": "/documents/analyze",
    "summarization": "/summarization/summarize",
    "classification": "/classification/classify",
    "recommendations": "/recommendations/suggest",
    "workflows": "/workflows/runs",
    "executions": "/executions/status",
    "safety": "/safety/check",
}


class ExecutionQuery(BaseModel):
    model_config = ConfigDict(extra="forbid")
    purpose: Literal["synthetic_review"]
    execution_id: UUID


def register(task: str, path: str):
    async def process(request: Request, payload: Scenario) -> Result:
        result = run(task, payload, request.state.request_id)
        checker = getattr(request.app.state, "source_checker", None)
        if task in ("assistant", "knowledge", "explain_report") and checker is not None:
            if request.headers.get("X-Approved-Model") != checker.model:
                raise HTTPException(403)
            result = await verify_example(
                checker, payload, result, request.app.state.settings.provider_timeout
            )
        if task in ("agents", "workflows"):
            state = request.app.state
            if not hasattr(state, "synthetic_runs"):
                state.synthetic_runs = OrderedDict()
            runs = state.synthetic_runs
            if len(runs) >= 128:
                runs.popitem(last=False)
            result.execution_id = uuid4()
            runs[result.execution_id] = (monotonic() + 600, result.status, task)
        return result

    router.post(path, operation_id="synthetic_" + task, max_body_size=2048)(process)


for task, path in PATHS.items():
    if task != "executions":
        register(task, path)


@router.post(
    PATHS["executions"], operation_id="synthetic_executions", max_body_size=2048
)
async def status(request: Request, payload: ExecutionQuery) -> Result:
    match = getattr(request.app.state, "synthetic_runs", {}).get(payload.execution_id)
    if not match or match[0] <= monotonic():
        raise HTTPException(404)
    return Result(
        request_id=UUID(request.state.request_id),
        task="executions",
        status=match[1],
        output=match[2],
        execution_id=payload.execution_id,
        source_refs=[],
    )
