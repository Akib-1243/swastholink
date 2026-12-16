import asyncio
from hashlib import sha256

from fastapi import APIRouter, Depends, HTTPException, Request
from fastapi.security import HTTPBearer

from app.features.extraction.service import ExtractionResult, transcribe

router = APIRouter(dependencies=[Depends(HTTPBearer())])
MAX_IMAGE_BYTES = 2 * 1024 * 1024
IMAGE_HEADERS = {"image/png": b"\x89PNG\r\n\x1a\n", "image/jpeg": b"\xff\xd8\xff"}


@router.post(
    "/extraction/extract",
    operation_id="extractSyntheticDocument",
    max_body_size=MAX_IMAGE_BYTES,
    openapi_extra={
        "requestBody": {
            "required": True,
            "content": {
                media_type: {"schema": {"type": "string", "format": "binary"}}
                for media_type in IMAGE_HEADERS
            },
        }
    },
)
async def extract(request: Request) -> ExtractionResult:
    if not getattr(request.state, "authenticated", False):
        raise HTTPException(401)
    header = IMAGE_HEADERS.get(request.headers.get("content-type", ""))
    if header is None:
        raise HTTPException(415)

    state = request.app.state
    config = state.settings
    slots = getattr(state, "execution_slots", None)
    if slots is None or not config.ocr_tools or not config.ocr_fixture_hashes:
        raise HTTPException(503)
    if slots.locked():
        raise HTTPException(429)

    try:
        async with slots, asyncio.timeout(config.request_timeout):
            image = bytearray()
            async for chunk in request.stream():
                if len(image) + len(chunk) > MAX_IMAGE_BYTES:
                    raise HTTPException(413)
                image.extend(chunk)
            if not image.startswith(header) or sha256(
                image
            ).hexdigest() not in config.ocr_fixture_hashes.split(","):
                raise HTTPException(422)
            try:
                return await transcribe(
                    bytes(image), config.ocr_tools, config.provider_timeout
                )
            except (RuntimeError, OSError, ValueError) as error:
                raise HTTPException(503) from error
    except TimeoutError as error:
        raise HTTPException(504) from error
