import asyncio
from collections.abc import AsyncIterator
from contextlib import asynccontextmanager

import httpx
from fastapi import FastAPI

from app.core.config import Settings
from app.llm.providers.synthetic import SyntheticProvider


@asynccontextmanager
async def lifespan(app: FastAPI) -> AsyncIterator[None]:
    config: Settings = app.state.settings
    async with httpx.AsyncClient(
        timeout=httpx.Timeout(config.provider_timeout, connect=config.connect_timeout),
        limits=httpx.Limits(max_connections=config.max_concurrency),
        follow_redirects=False,
        trust_env=False,
    ) as client:
        app.state.http = client
        app.state.execution_slots = asyncio.BoundedSemaphore(config.max_concurrency)
        app.state.provider = SyntheticProvider() if config.mode == "synthetic" else None
        try:
            yield
        finally:
            app.state.provider = None
            app.state.execution_slots = None
