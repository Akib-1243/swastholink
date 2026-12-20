"""Records which model produced a result. Metadata only, never prompts."""

from dataclasses import dataclass
from datetime import datetime, timezone


@dataclass(frozen=True)
class ModelRecord:
    model: str
    task: str
    produced_at: str


def record(model: str, task: str) -> ModelRecord:
    if not isinstance(model, str) or not 1 <= len(model) <= 200:
        raise ValueError("Invalid model identifier")
    if not isinstance(task, str) or not 1 <= len(task) <= 64:
        raise ValueError("Invalid task name")
    return ModelRecord(model=model, task=task, produced_at=datetime.now(timezone.utc).isoformat())
