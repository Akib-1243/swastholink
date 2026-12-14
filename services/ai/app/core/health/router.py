from typing import Literal

from fastapi import APIRouter, Request
from pydantic import BaseModel
from starlette.responses import JSONResponse

router = APIRouter()
probe_router = APIRouter()


class HealthResponse(BaseModel):
    status: Literal["ok"] = "ok"


class ProbeResponse(BaseModel):
    status: Literal["live", "ready", "unavailable"]


@router.get("/health", response_model=HealthResponse)
async def health() -> HealthResponse:
    return HealthResponse()


@probe_router.get("/health/live", response_model=ProbeResponse)
async def live() -> ProbeResponse:
    return ProbeResponse(status="live")


@probe_router.get(
    "/health/ready",
    response_model=ProbeResponse,
    responses={503: {"model": ProbeResponse}},
)
async def ready(request: Request) -> ProbeResponse | JSONResponse:
    state = request.app.state
    http_client = getattr(state, "http", None)
    if (
        http_client is None
        or http_client.is_closed
        or getattr(state, "execution_slots", None) is None
        or (state.settings.mode == "synthetic" and state.provider is None)
    ):
        return JSONResponse(status_code=503, content={"status": "unavailable"})

    return ProbeResponse(status="ready")
