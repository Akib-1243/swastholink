"""API-layer task catalogue listing every operation the private service can run."""

from app.schemas.tasks import TaskName, TaskStatus

PATHS = {
    "assistant": "/assistant/messages",
    "explain_report": "/assistant/explain-report",
    "agents": "/agents/runs",
    "clinical_intelligence": "/clinical-intelligence/clinical-summary",
    "operational_intelligence": "/operational-intelligence/summarize",
    "population_health": "/population-health/aggregate-insights",
    "knowledge": "/knowledge/search",
    "retrieval": "/retrieval/search",
    "embeddings": "/embeddings/embed",
    "documents": "/documents/analyze",
    "summarization": "/summarization/summarize",
    "classification": "/classification/classify",
    "recommendations": "/recommendations/suggest",
    "workflows": "/workflows/runs",
    "executions": "/executions/status",
    "safety": "/safety/check",
    "evaluation": "/evaluation/evaluate",
    "extraction": "/extraction/extract",
}


def catalogue() -> list[dict[str, str]]:
    return [
        {"task": name.value, "path": "/v1" + PATHS[name.value], "status": TaskStatus.QUEUED.value}
        for name in TaskName
    ]
