"""Liveness probe shared by the health router."""

from typing import Literal

from pydantic import BaseModel


class Liveness(BaseModel):
    status: Literal["live"] = "live"


def probe() -> Liveness:
    return Liveness()
