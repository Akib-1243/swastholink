import asyncio
from contextlib import asynccontextmanager

import httpx

from app.core.config import settings


@asynccontextmanager
async def lifespan(app):
    async with httpx.AsyncClient(timeout=settings.request_timeout, follow_redirects=False, trust_env=False) as client:
        app.state.http = client
        app.state.execution_slots = asyncio.Semaphore(settings.max_concurrency)
        yield
