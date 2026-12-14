from fastapi import FastAPI, Request
from fastapi.exceptions import RequestValidationError
from starlette.exceptions import HTTPException

from app.api.router import router
from app.core.config import settings
from app.core.exceptions import problem
from app.core.lifecycle import lifespan
from app.core.request_context import request_id

local = settings.environment == "local"
app = FastAPI(title="SwasthoLink Intelligence", lifespan=lifespan,
              docs_url="/docs" if local else None,
              redoc_url=None, openapi_url="/openapi.json" if local else None)
app.include_router(router)

@app.exception_handler(HTTPException)
async def http_error(request, exc):
    response = problem(request, exc.status_code)
    if exc.status_code == 405 and exc.headers and "Allow" in exc.headers:
        response.headers["Allow"] = exc.headers["Allow"]
    return response

@app.exception_handler(RequestValidationError)
async def validation_error(request, exc):
    return problem(request, 422)

@app.middleware("http")
async def security_headers(request: Request, call_next):
    # Unauthenticated health callers cannot supply trusted correlation identifiers.
    from secrets import compare_digest
    trusted = bool(settings.service_token) and compare_digest(request.headers.get("authorization", "").encode(), ("Bearer " + settings.service_token).encode())
    request.state.request_id = request_id(request.headers.get("x-request-id") if trusted else None)
    try:
        response = await call_next(request)
    except Exception:  # noqa: BLE001 - outermost boundary must convert any failure into a problem response
        response = problem(request, 500)
    response.headers["X-Request-ID"] = request.state.request_id
    response.headers["X-Content-Type-Options"] = "nosniff"
    response.headers["Cache-Control"] = "no-store, private"
    return response
