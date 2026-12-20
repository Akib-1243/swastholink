"""Routing table and helpers for assistant endpoints used by the scenario API layer."""

from app.features.assistant.prompts import render
from app.features.assistant.streaming import chunks

PATHS = {
    "assistant": "/assistant/messages",
    "explain_report": "/assistant/explain-report",
    "summarization": "/summarization/summarize",
}

__all__ = ["PATHS", "chunks", "render"]
