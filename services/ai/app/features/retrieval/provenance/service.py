"""Builds and verifies provenance for one bounded result."""

from app.features.retrieval.provenance.model_tracking import record
from app.features.retrieval.provenance.schemas import CitationCheck, ProvenanceRecord
from app.features.retrieval.provenance.source_tracking import SourceLedger


def build(
    request_id: str,
    model: str,
    task: str,
    source_refs: list[str],
    supplied: set[str],
) -> ProvenanceRecord:
    if not isinstance(request_id, str) or not 1 <= len(request_id) <= 36:
        raise ValueError("Invalid request identifier")
    verified = SourceLedger(supplied).verify(source_refs)
    record(model, task)
    return ProvenanceRecord(request_id=request_id, model=model, source_refs=list(verified))


def verify(source_refs: list[str], supplied: set[str]) -> CitationCheck:
    try:
        verified = SourceLedger(supplied).verify(source_refs)
    except ValueError:
        return CitationCheck(verified=False, source_refs=[])
    return CitationCheck(verified=True, source_refs=list(verified))
