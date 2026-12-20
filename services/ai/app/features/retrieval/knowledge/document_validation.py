"""Validation for knowledge documents before ingestion."""

MAX_BYTES = 12000


def validate_document(source_id: str, text: str) -> str:
    if not isinstance(source_id, str) or not 1 <= len(source_id) <= 64:
        raise ValueError("Invalid source identifier")
    if any(ch.isspace() or not ch.isprintable() for ch in source_id):
        raise ValueError("Invalid source identifier")
    if not isinstance(text, str) or not text.strip():
        raise ValueError("Document is empty")
    if len(text.encode("utf-8")) > MAX_BYTES:
        raise ValueError("Document exceeds the local bound")
    return text.strip()
