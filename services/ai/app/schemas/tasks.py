"""Task catalogue and bounded task status values for the private service."""

from enum import StrEnum


class TaskName(StrEnum):
    ASSISTANT = "assistant"
    EXPLAIN_REPORT = "explain_report"
    AGENTS = "agents"
    CLINICAL_INTELLIGENCE = "clinical_intelligence"
    OPERATIONAL_INTELLIGENCE = "operational_intelligence"
    POPULATION_HEALTH = "population_health"
    KNOWLEDGE = "knowledge"
    RETRIEVAL = "retrieval"
    EMBEDDINGS = "embeddings"
    DOCUMENTS = "documents"
    SUMMARIZATION = "summarization"
    CLASSIFICATION = "classification"
    RECOMMENDATIONS = "recommendations"
    WORKFLOWS = "workflows"
    EXECUTIONS = "executions"
    SAFETY = "safety"
    EVALUATION = "evaluation"
    EXTRACTION = "extraction"


class TaskStatus(StrEnum):
    QUEUED = "queued"
    RUNNING = "running"
    DONE = "done"
    FAILED = "failed"
