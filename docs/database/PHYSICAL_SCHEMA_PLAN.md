# Migration and integrity

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Data dictionary is extracted from 240 proposed definitions, not DDL. Reconcile against real migrations and existing data. Classify append-only tables before adding common columns. Resolve FK targets, nullability, precision, status codes, unique keys and deletion behavior; use explicit domain invariants and indexes based on query plans. Expand/backfill/validate/contract in compatible releases. Use least-privilege migration and runtime roles; review tenant constraints and optional RLS, including connection pool context resets. Rehearse with synthetic fixtures and isolated restore before executing production changes.
