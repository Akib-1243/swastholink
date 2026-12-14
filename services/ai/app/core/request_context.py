from uuid import UUID, uuid4


def request_id(value: str | None = None) -> str:
    # Only UUID correlation values are accepted; never use arbitrary header text.
    try:
        return str(UUID(value)) if value and len(value) == 36 else str(uuid4())
    except ValueError:
        return str(uuid4())
