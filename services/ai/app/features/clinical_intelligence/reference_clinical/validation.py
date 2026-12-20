"""Checks that a draft summary stays grounded in supplied lines and gives no diagnosis."""

from app.features.safety.output_validation import has_definitive_diagnosis


def validate_draft(text: str, supplied_refs: set[str], cited_refs: list[str]) -> list[str]:
    reasons: list[str] = []
    if not isinstance(text, str) or not text.strip() or len(text) > 3000:
        return ["invalid_output"]
    if has_definitive_diagnosis(text):
        reasons.append("definitive_diagnosis")
    if any(ref not in supplied_refs for ref in cited_refs):
        reasons.append("unverified_citation")
    return reasons
