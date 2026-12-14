import json
from datetime import UTC, datetime
from time import perf_counter

from fastapi import Request

from app.core.config import Settings


def log_request(request: Request, status: int, started: float) -> None:
    # Use only framework route templates. Request paths, headers, exception text
    # and provider content can all contain sensitive or user-supplied values.
    config: Settings = request.app.state.settings
    route = getattr(request.scope.get("route"), "path", "unmatched")
    event = {
        "timestamp": datetime.now(UTC).isoformat(),
        "service": "ai",
        "environment": config.environment,
        "release": config.release,
        "severity": "ERROR"
        if status >= 500
        else "WARNING"
        if status >= 400
        else "INFO",
        "event": "http.request",
        "request_id": request.state.request_id,
        "route": route,
        "status": status,
        "duration_ms": round((perf_counter() - started) * 1000, 2),
    }
    print(json.dumps(event, separators=(",", ":")), flush=True)
