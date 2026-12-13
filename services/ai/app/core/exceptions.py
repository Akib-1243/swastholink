from fastapi import Request
from fastapi.responses import JSONResponse

TITLES = {400: "Bad request", 401: "Unauthorized", 403: "Forbidden", 404: "Not found", 405: "Method not allowed", 422: "Invalid request", 429: "Too many requests", 503: "Service unavailable"}

def problem(request: Request, status: int) -> JSONResponse:
    from app.core.request_context import request_id
    correlation = getattr(request.state, "request_id", None) or request_id()
    return JSONResponse(status_code=status, media_type="application/problem+json", content={"type": "about:blank", "title": TITLES.get(status, "Request failed"), "status": status, "request_id": correlation}, headers={"Cache-Control": "no-store, private", "X-Request-ID": correlation, "X-Content-Type-Options": "nosniff"})
