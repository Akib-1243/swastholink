from time import perf_counter

from fastapi import FastAPI, Request
from fastapi.exceptions import RequestValidationError
from starlette.exceptions import HTTPException
from starlette.middleware.base import RequestResponseEndpoint
from starlette.responses import Response

from app.api.router import router
from app.api.v1.evaluations import router as evaluations
from app.api.v1.extraction import router as extraction
from app.api.v1.scenarios import router as scenarios
from app.core.config import Settings, settings
from app.core.exceptions import problem
from app.core.lifecycle import lifespan
from app.core.logging import log_request, log_unhandled
from app.core.rate_limiting import RateLimiter, caller_key
from app.core.request_context import request_id
from app.core.security import authenticated


async def http_error(request: Request, exc: HTTPException) -> Response:
    response = problem(request, exc.status_code)
    if exc.status_code == 405 and exc.headers and "Allow" in exc.headers:
        response.headers["Allow"] = exc.headers["Allow"]
    if exc.status_code == 401:
        response.headers["WWW-Authenticate"] = "Bearer"
    if exc.status_code == 429:
        response.headers["Retry-After"] = "1"
    return response


async def validation_error(request: Request, exc: RequestValidationError) -> Response:
    return problem(request, 422)


async def security_headers(
    request: Request, call_next: RequestResponseEndpoint
) -> Response:
    started = perf_counter()
    config: Settings = request.app.state.settings
    credentials = request.headers.getlist("authorization")
    trusted = len(credentials) == 1 and authenticated(
        credentials[0], config.service_token
    )
    request.state.authenticated = trusted
    request.state.request_id = request_id(
        request.headers.get("x-request-id") if trusted else None
    )
    limiter: RateLimiter | None = getattr(request.app.state, "rate_limiter", None)
    if limiter is not None:
        peer = request.client.host if request.client else None
        # A valid credential is its own bucket; anything else shares its peer-address bucket.
        if not limiter.allow(caller_key(credentials[0] if trusted else None, peer)):
            response = problem(request, 429)
            response.headers["Retry-After"] = "1"
            log_request(request, 429, started)
            return response
    try:
        response = await call_next(request)
        # Starlette can emit a plain-text 413 before the exception handler.
        if response.status_code == 413:
            response = problem(request, 413)
    except Exception as exc:  # noqa: BLE001 - keep all unexpected failures inside the safe API boundary
        # Only the exception type is logged; its message may echo supplied content.
        log_unhandled(request, type(exc).__name__)
        response = problem(request, 500)
    response.headers["X-Request-ID"] = request.state.request_id
    response.headers["X-Content-Type-Options"] = "nosniff"
    response.headers["Cache-Control"] = "no-store, private"
    log_request(request, response.status_code, started)
    return response


def create_app(config: Settings) -> FastAPI:
    local = config.environment == "local"
    instance = FastAPI(
        title="SwasthoLink Intelligence",
        lifespan=lifespan,
        docs_url="/docs" if local else None,
        redoc_url=None,
        openapi_url="/openapi.json" if local else None,
        redirect_slashes=False,
        # Framework telemetry can include exception messages or supplied bodies.
        telemetry={
            "tracing": False,
            "metrics": False,
            "logs": False,
            "auto_configure": False,
        },
    )
    instance.state.settings = config
    instance.state.rate_limiter = RateLimiter(config.rate_limit_per_minute)
    instance.include_router(router)
    if config.mode == "synthetic" and config.environment in {"local", "testing"}:
        instance.include_router(evaluations, prefix="/v1")
        instance.include_router(scenarios, prefix="/v1")
        instance.include_router(extraction, prefix="/v1")
    instance.exception_handler(HTTPException)(http_error)
    instance.exception_handler(RequestValidationError)(validation_error)
    instance.middleware("http")(security_headers)
    return instance


app = create_app(settings)
