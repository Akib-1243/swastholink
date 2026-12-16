from hashlib import sha256

import httpx
import pytest

from app.api.v1 import extraction
from app.core.config import Settings
from app.features.extraction.service import ExtractionResult
from app.main import create_app

IMAGE = b"\x89PNG\r\n\x1a\nsynthetic test stub"
TOKEN = "synthetic-" * 4
PATH = "/v1/extraction/extract"
HEADERS = {"authorization": "Bearer " + TOKEN, "content-type": "image/png"}


@pytest.mark.asyncio
async def test_requires_service_identity_and_allowlisted_bytes(monkeypatch):
    async def transcribe(image, tools, deadline):
        assert image == IMAGE
        return ExtractionResult(text="Example value: 12.4")

    monkeypatch.setattr(extraction, "transcribe", transcribe)
    app = create_app(
        Settings(
            environment="testing",
            mode="synthetic",
            service_token=TOKEN,
            ocr_tools="isolated",
            ocr_fixture_hashes=sha256(IMAGE).hexdigest(),
        )
    )
    async with (
        app.router.lifespan_context(app),
        httpx.AsyncClient(
            transport=httpx.ASGITransport(app=app), base_url="http://ai"
        ) as client,
    ):
        assert (await client.post(PATH, content=IMAGE)).status_code == 401
        assert (
            await client.post(PATH, content=IMAGE + b"other", headers=HEADERS)
        ).status_code == 422
        response = await client.post(PATH, content=IMAGE, headers=HEADERS)
    assert response.status_code == 200
    assert response.json() == {"text": "Example value: 12.4"}
    assert response.headers["cache-control"] == "no-store, private"


@pytest.mark.asyncio
async def test_ocr_failure_is_safe_and_disabled_has_no_route(monkeypatch, client):
    assert (await client.post(PATH, content=IMAGE, headers=HEADERS)).status_code == 404

    async def fail(*args):
        raise RuntimeError("synthetic private text")

    monkeypatch.setattr(extraction, "transcribe", fail)
    app = create_app(
        Settings(
            environment="testing",
            mode="synthetic",
            service_token=TOKEN,
            ocr_tools="isolated",
            ocr_fixture_hashes=sha256(IMAGE).hexdigest(),
        )
    )
    async with (
        app.router.lifespan_context(app),
        httpx.AsyncClient(
            transport=httpx.ASGITransport(app=app), base_url="http://ai"
        ) as enabled,
    ):
        response = await enabled.post(PATH, content=IMAGE, headers=HEADERS)
    assert response.status_code == 503
    assert "synthetic private text" not in response.text
