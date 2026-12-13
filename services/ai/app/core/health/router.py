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
def health():
    return {"status": "ok"}

@probe_router.get("/health/live", response_model=ProbeResponse)
def live() -> ProbeResponse:
    return ProbeResponse(status="live")

@probe_router.get("/health/ready", response_model=ProbeResponse)
def ready(request: Request) -> ProbeResponse | JSONResponse:
    http_client = getattr(request.app.state, "http", None)
    execution_slots = getattr(request.app.state, "execution_slots", None)
    if http_client is None or http_client.is_closed or execution_slots is None:
        return JSONResponse(status_code=503, content={"status": "unavailable"})

    return ProbeResponse(status="ready")
