import asyncio
import json
import os
from pathlib import Path
from shutil import which

from pydantic import BaseModel, ConfigDict, Field


class ExtractionResult(BaseModel):
    model_config = ConfigDict(extra="forbid")
    text: str = Field(max_length=12000)


async def transcribe(image: bytes, tools: str, deadline: float) -> ExtractionResult:
    node = which("node")
    if node is None or not Path(tools).is_absolute():
        raise RuntimeError("Local OCR unavailable")
    worker = await asyncio.create_subprocess_exec(
        node,
        str(Path(__file__).with_name("document_ocr_worker.mjs")),
        env={
            # The process has no service token or application credentials.
            **{
                key: os.environ[key]
                for key in ("SYSTEMROOT", "TEMP", "TMP", "TMPDIR")
                if key in os.environ
            },
            "SWASTHOLINK_OCR_TOOLS": tools,
        },
        stdin=asyncio.subprocess.PIPE,
        stdout=asyncio.subprocess.PIPE,
        stderr=asyncio.subprocess.DEVNULL,
    )
    try:
        async with asyncio.timeout(deadline):
            output, _ = await worker.communicate(image)
    finally:
        if worker.returncode is None:
            try:
                worker.kill()
            except ProcessLookupError:
                pass
            await worker.wait()
    if worker.returncode or len(output) > 96_000:
        raise RuntimeError("Local OCR failed")
    return ExtractionResult.model_validate(json.loads(output))
