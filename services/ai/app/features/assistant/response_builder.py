"""Assembles one bounded task result from verified parts."""

from uuid import UUID

from app.features.assistant.schemas import Result

ALLOWED_STATUS = ("supported", "missing", "conflict", "refused", "awaiting_review")


def build(
    request_id: str,
    task: str,
    status: str,
    output: str,
    source_refs: list[str],
    model: str = "synthetic-v1",
    execution_id: str | None = None,
    vector: list[float] | None = None,
) -> Result:
    if status not in ALLOWED_STATUS:
        raise ValueError("Invalid status")
    if len(set(source_refs)) != len(source_refs) or len(source_refs) > 10:
        raise ValueError("Invalid source references")
    return Result(
        request_id=UUID(request_id),
        task=task,
        status=status,
        output=output[:1200],
        source_refs=list(source_refs),
        model=model,
        execution_id=UUID(execution_id) if execution_id else None,
        vector=vector,
    )
