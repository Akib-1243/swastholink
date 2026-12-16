"""Bounded pgvector persistence primitives; no public API or implicit access scope.

The caller must first obtain an authorized document-version scope from Laravel.
The adapter deliberately does not acquire connections or commit transactions;
wire a locked PostgreSQL driver and a restricted role before enabling retrieval.
"""

import math
from collections.abc import Sequence
from dataclasses import dataclass
from typing import Any
from uuid import UUID


def _uuid(value: str) -> str:
    return str(UUID(value))


def _model(value: str) -> str:
    if not isinstance(value, str) or not value.strip() or len(value) > 200:
        raise ValueError("Invalid embedding model version")
    return value


def _vector(values: Sequence[float]) -> str:
    if not 1 <= len(values) <= 4096:
        raise ValueError("Invalid embedding dimensions")
    if any(isinstance(x, bool) or not isinstance(x, (int, float)) for x in values):
        raise ValueError("Invalid embedding value")
    if any(not math.isfinite(x) or abs(x) > 3.4e38 for x in values) or not any(values):
        raise ValueError("Invalid embedding vector")
    return "[" + ",".join(str(float(x)) for x in values) + "]"


@dataclass(frozen=True)
class AuthorizedScope:
    patient_id: str
    document_version_ids: tuple[str, ...]

    def __post_init__(self) -> None:
        object.__setattr__(self, "patient_id", _uuid(self.patient_id))
        if not 1 <= len(self.document_version_ids) <= 1000:
            raise ValueError("An explicit nonempty bounded document scope is required")
        object.__setattr__(self, "document_version_ids", tuple(dict.fromkeys(
            _uuid(value) for value in self.document_version_ids
        )))


@dataclass(frozen=True)
class RetrievedChunk:
    document_version_id: str
    chunk_index: int
    text: str
    distance: float


class PgvectorStore:
    """DB-API 2.0 connection adapter (psycopg-compatible parameter syntax)."""

    def __init__(self, connection: Any) -> None:
        self.connection = connection

    def put_chunk(self, scope: AuthorizedScope, document_version_id: str,
                  chunk_index: int, text: str, model: str,
                  embedding: Sequence[float]) -> None:
        version = _uuid(document_version_id)
        if version not in scope.document_version_ids:
            raise PermissionError("Document version outside authorized scope")
        if type(chunk_index) is not int or not 0 <= chunk_index <= 100000:
            raise ValueError("Invalid chunk index")
        if not isinstance(text, str) or not text.strip() or len(text) > 16000 or "\x00" in text:
            raise ValueError("Invalid chunk text")
        vector = _vector(embedding)
        with self.connection.cursor() as cursor:
            cursor.execute("""
                INSERT INTO intelligence.document_embeddings
                    (patient_id, document_version_id, chunk_index, model, dimensions, chunk_text, embedding)
                VALUES (%s::uuid, %s::uuid, %s, %s, %s, %s, %s::public.vector)
                ON CONFLICT (patient_id, document_version_id, chunk_index, model)
                DO UPDATE SET dimensions = EXCLUDED.dimensions,
                    chunk_text = EXCLUDED.chunk_text, embedding = EXCLUDED.embedding
                """, (scope.patient_id, version, chunk_index, _model(model), len(embedding), text, vector))

    def search(self, scope: AuthorizedScope, model: str,
               embedding: Sequence[float], limit: int = 5) -> list[RetrievedChunk]:
        if type(limit) is not int or not 1 <= limit <= 20:
            raise ValueError("Invalid retrieval limit")
        vector = _vector(embedding)
        # Materialize the authorization and dimension filter BEFORE ranking.
        with self.connection.cursor() as cursor:
            cursor.execute("""
                WITH scoped AS MATERIALIZED (
                    SELECT document_version_id, chunk_index, chunk_text, embedding
                    FROM intelligence.document_embeddings
                    WHERE patient_id = %s::uuid
                      AND document_version_id = ANY(%s::uuid[])
                      AND model = %s AND dimensions = %s
                )
                SELECT document_version_id, chunk_index, chunk_text,
                       embedding OPERATOR(public.<=>) %s::public.vector AS distance
                FROM scoped
                ORDER BY distance, document_version_id, chunk_index
                LIMIT %s
                """, (scope.patient_id, list(scope.document_version_ids), _model(model), len(embedding), vector, limit))
            rows = cursor.fetchall()
        return [RetrievedChunk(str(row[0]), row[1], row[2], float(row[3])) for row in rows]

    def delete_versions(self, scope: AuthorizedScope) -> None:
        """Caller must authorize retention/deletion separately from retrieval."""
        with self.connection.cursor() as cursor:
            cursor.execute("""
                DELETE FROM intelligence.document_embeddings
                WHERE patient_id = %s::uuid AND document_version_id = ANY(%s::uuid[])
                """, (scope.patient_id, list(scope.document_version_ids)))
