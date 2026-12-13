def verify_citations(citations: list[str], retrieved_source_ids: set[str]) -> tuple[str, ...]:
    if any(not citation or citation not in retrieved_source_ids for citation in citations):
        raise ValueError("Unverified source reference")
    return tuple(dict.fromkeys(citations))
