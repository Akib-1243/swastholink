"""Runs one bounded knowledge ingestion as a single-shot worker job."""

from app.features.retrieval.knowledge.service import ingest_document


def run_once(source_id: str, text: str, approved: bool = False) -> dict:
    return ingest_document(source_id, text, approved)
