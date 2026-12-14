from secrets import compare_digest

from fastapi import Header, HTTPException

from app.core.config import settings


def require_service_token(authorization: str = Header(default="")) -> None:
    if not settings.service_token:
        raise HTTPException(status_code=503, detail="Service unavailable")
    expected = "Bearer " + settings.service_token
    if not compare_digest(authorization.encode(), expected.encode()):
        raise HTTPException(status_code=401, detail="Unauthorized")
