import asyncio
from collections.abc import Callable, Coroutine
from typing import Any

from fastapi import APIRouter, Depends, HTTPException, Request, Response
from fastapi.routing import APIRoute
from fastapi.security import HTTPBearer

from app.features.evaluation.schemas import EvaluationRequest, EvaluationResult
from app.features.evaluation.service import evaluate


class ProcessingRoute(APIRoute):
    """Check service identity before FastAPI parses the request body."""

    def get_route_handler(self) -> Callable[[Request], Coroutine[Any, Any, Response]]:
        handler = super().get_route_handler()

        async def protected(request: Request) -> Response:
            if not getattr(request.state, "authenticated", False):
                raise HTTPException(401)
            content_type = request.headers.get("content-type", "").partition(";")[0]
            if content_type.strip().lower() != "application/json":
                raise HTTPException(415)
            state = request.app.state
            slots = getattr(state, "execution_slots", None)
            if slots is None or state.provider is None:
                raise HTTPException(503)
            # No unbounded queue. The semaphore is process-local only.
            if slots.locked():
                raise HTTPException(429)
            # No await happens between the check above and this acquire, and a free
            # asyncio.Semaphore is taken without yielding, so no other request can
            # slip in between. A request that cannot get a slot now gets 429, never
            # a queued wait.
            await slots.acquire()
            try:
                async with asyncio.timeout(state.settings.request_timeout):
                    return await handler(request)
            except TimeoutError as exc:
                raise HTTPException(504) from exc
            finally:
                slots.release()

        return protected


router = APIRouter(route_class=ProcessingRoute, dependencies=[Depends(HTTPBearer())])


@router.post(
    "/evaluation/evaluate",
    operation_id="evaluateSyntheticSource",
    max_body_size=256 * 1024,
    responses={
        code: {"description": reason, "content": {"application/problem+json": {}}}
        for code, reason in {
            401: "Unauthorized",
            413: "Body too large",
            415: "Unsupported media type",
            422: "Invalid fixture",
            429: "Capacity exhausted",
            502: "Invalid provider result",
            503: "Unavailable",
            504: "Deadline exceeded",
        }.items()
    },
)
async def run_evaluation(
    request: Request, payload: EvaluationRequest
) -> EvaluationResult:
    """Check a fixed synthetic fixture, without accepting prompts or patient data."""
    state = request.app.state
    return await evaluate(payload, state.provider, state.settings.provider_timeout)
