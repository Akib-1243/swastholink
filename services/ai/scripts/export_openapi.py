"""Run from services/ai using python -m scripts.export_openapi."""

import json
import secrets
from pathlib import Path

from app.core.config import Settings
from app.main import create_app


def private_schema() -> dict:
    # Export the maximum supported surface even with processing disabled locally.
    config = Settings(
        environment="testing", mode="synthetic", service_token=secrets.token_urlsafe(32)
    )
    return create_app(config).openapi()


if __name__ == "__main__":
    Path(__file__).resolve().parents[1].joinpath("openapi.json").write_text(
        json.dumps(private_schema(), indent=2) + "\n", encoding="utf-8", newline="\n"
    )
