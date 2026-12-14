from secrets import compare_digest

from fastapi import Header, HTTPException

from app.core.config import settings


def authenticated(authorization: str, token: str) -> bool:
    return bool(token) and compare_digest(
        authorization.encode(), ("Bearer " + token).encode()
    )


def require_service_token(authorization: str = Header(default="")) -> None:
    if not settings.service_token:
        raise HTTPException(status_code=503, detail="Service unavailable")
    if not authenticated(authorization, settings.service_token):
        raise HTTPException(status_code=401, detail="Unauthorized")
