from http import HTTPStatus

from fastapi import Request
from fastapi.responses import JSONResponse

from app.core.request_context import request_id


def problem(request: Request, status: int) -> JSONResponse:
    correlation = getattr(request.state, "request_id", None) or request_id()
    return JSONResponse(
        status_code=status,
        media_type="application/problem+json",
        content={
            "type": "about:blank",
            "title": HTTPStatus(status).phrase
            if status in HTTPStatus
            else "Request failed",
            "status": status,
            "request_id": correlation,
        },
        headers={
            "Cache-Control": "no-store, private",
            "X-Request-ID": correlation,
            "X-Content-Type-Options": "nosniff",
        },
    )
