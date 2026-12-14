-- Run manually with a migration role on the intended synthetic-data database.
-- Do not grant FastAPI ownership or access to Laravel's business tables.
BEGIN;
CREATE EXTENSION IF NOT EXISTS vector WITH SCHEMA public;
CREATE SCHEMA IF NOT EXISTS intelligence;
REVOKE ALL ON SCHEMA intelligence FROM PUBLIC;
CREATE TABLE IF NOT EXISTS intelligence.document_embeddings (
    patient_id uuid NOT NULL,
    document_version_id uuid NOT NULL,
    chunk_index integer NOT NULL CHECK (chunk_index BETWEEN 0 AND 100000),
    model text NOT NULL CHECK (char_length(model) BETWEEN 1 AND 200),
    dimensions integer NOT NULL CHECK (dimensions BETWEEN 1 AND 4096),
    chunk_text text NOT NULL CHECK (char_length(chunk_text) BETWEEN 1 AND 16000),
    embedding public.vector NOT NULL,
    PRIMARY KEY (patient_id, document_version_id, chunk_index, model),
    CHECK (public.vector_dims(embedding) = dimensions)
);
REVOKE ALL ON TABLE intelligence.document_embeddings FROM PUBLIC;
COMMIT;
-- Explicitly grant USAGE on intelligence and only SELECT/INSERT/UPDATE/DELETE
-- on this table to a dedicated non-owner runtime role after scope review.
