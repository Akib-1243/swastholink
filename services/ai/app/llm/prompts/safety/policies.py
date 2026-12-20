"""Bounded safety policy limits shared by prompt builders."""

MAX_PROMPT = 6000

POLICY_TEXT = {
    "low": "Answer only from the supplied lines and cite them.",
    "moderate": "Answer only from the supplied lines, cite them and flag uncertainty for review.",
    "high": "Do not answer. Direct the person to a qualified clinician or emergency service.",
}


def policy_for(risk: str) -> str:
    if risk not in POLICY_TEXT:
        raise ValueError("Unknown risk level")
    return POLICY_TEXT[risk]
