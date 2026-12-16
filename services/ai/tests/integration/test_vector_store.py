"""Driver-independent adapter tests. No real PostgreSQL connection is claimed."""
import unittest
from unittest.mock import MagicMock

from app.integrations.vector_store.pgvector import (
    AuthorizedScope,
    PgvectorStore,
    RetrievedChunk,
)

PATIENT = "00000000-0000-4000-8000-000000000001"
VERSION = "00000000-0000-4000-8000-000000000002"
OTHER = "00000000-0000-4000-8000-000000000003"


class PgvectorStoreTests(unittest.TestCase):
    def setUp(self):
        self.connection = MagicMock()
        self.cursor = self.connection.cursor.return_value.__enter__.return_value
        self.store = PgvectorStore(self.connection)
        self.scope = AuthorizedScope(PATIENT, (VERSION,))

    def test_reject_empty_scope(self):
        with self.assertRaises(ValueError):
            AuthorizedScope(PATIENT, ())

    def test_reject_malformed_uuid(self):
        with self.assertRaises(ValueError):
            AuthorizedScope(PATIENT, ("' OR true;--",))

    def test_scope_deduplicates(self):
        self.assertEqual(AuthorizedScope(PATIENT, (VERSION, VERSION)).document_version_ids, (VERSION,))

    def test_unauthorized_write_denied_before_io(self):
        with self.assertRaises(PermissionError):
            self.store.put_chunk(self.scope, OTHER, 0, "synthetic", "model-v1", [0.1, 0.2])
        self.connection.cursor.assert_not_called()

    def test_scoped_write_parameterized(self):
        self.store.put_chunk(self.scope, VERSION, 0, "synthetic ' report", "model-v1", [0.1, 0.2])
        sql, params = self.cursor.execute.call_args.args
        self.assertIn("ON CONFLICT (patient_id, document_version_id, chunk_index, model)", sql)
        self.assertEqual(params, (PATIENT, VERSION, 0, "model-v1", 2, "synthetic ' report", "[0.1,0.2]"))
        self.assertNotIn("synthetic ' report", sql)
        self.connection.commit.assert_not_called()

    def test_search_filters_before_ranking(self):
        self.cursor.fetchall.return_value = [(VERSION, 0, "synthetic report", 0.1)]
        result = self.store.search(self.scope, "model-v1", [0.1, 0.2], 3)
        sql, params = self.cursor.execute.call_args.args
        self.assertIn("WITH scoped AS MATERIALIZED", sql)
        self.assertIn("patient_id = %s::uuid", sql)
        self.assertIn("document_version_id = ANY(%s::uuid[])", sql)
        self.assertIn("model = %s AND dimensions = %s", sql)
        self.assertLess(sql.index("WHERE"), sql.index("ORDER BY"))
        self.assertEqual(params, (PATIENT, [VERSION], "model-v1", 2, "[0.1,0.2]", 3))
        self.assertEqual(result, [RetrievedChunk(VERSION, 0, "synthetic report", 0.1)])

    def test_reject_bad_vectors(self):
        for vector in ([], [0.0], [float('nan')], [float('inf')], [True], ["0.1"], [1e100]):
            with self.subTest(vector=vector), self.assertRaises(ValueError):
                self.store.search(self.scope, "model-v1", vector)
        self.connection.cursor.assert_not_called()

    def test_reject_bad_limit(self):
        for limit in (0, 21, True):
            with self.assertRaises(ValueError):
                self.store.search(self.scope, "model-v1", [0.1], limit)
        self.connection.cursor.assert_not_called()

    def test_delete_scoped(self):
        self.store.delete_versions(self.scope)
        sql, params = self.cursor.execute.call_args.args
        self.assertIn("patient_id = %s::uuid AND document_version_id = ANY(%s::uuid[])", sql)
        self.assertEqual(params, (PATIENT, [VERSION]))
