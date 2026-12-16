-- Run with psql as swastholink_api or swastholink_ai (not the owner).
-- Read-only check; no row data, credentials or schema changes are printed.
\set ON_ERROR_STOP on
BEGIN READ ONLY;
DO $$
DECLARE r pg_roles%ROWTYPE;
        embeddings_oid oid;
BEGIN
    SELECT * INTO STRICT r FROM pg_roles WHERE rolname = current_user;
    IF current_database() <> 'neondb' OR current_user NOT IN ('swastholink_api', 'swastholink_ai') THEN
        RAISE EXCEPTION 'Incorrect database or runtime role';
    END IF;
    IF r.rolsuper OR r.rolcreatedb OR r.rolcreaterole OR r.rolreplication OR r.rolbypassrls
       OR EXISTS (SELECT 1 FROM pg_auth_members WHERE member = r.oid)
       OR EXISTS (SELECT 1 FROM pg_database WHERE datname = current_database() AND datdba = r.oid)
       OR EXISTS (SELECT 1 FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
                  WHERE c.relowner = r.oid AND n.nspname IN ('public', 'intelligence'))
       OR has_schema_privilege(current_user, 'public', 'CREATE')
       OR has_schema_privilege(current_user, 'intelligence', 'CREATE') THEN
        RAISE EXCEPTION 'Unexpected elevated runtime privileges';
    END IF;
    IF current_user = 'swastholink_api' THEN
        -- Resolve by catalog OID because the API lacks USAGE on intelligence.
        SELECT c.oid INTO STRICT embeddings_oid
        FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
        WHERE n.nspname = 'intelligence' AND c.relname = 'document_embeddings'
          AND c.relkind IN ('r', 'p');
        IF NOT has_table_privilege(current_user, 'public.users', 'SELECT')
           OR NOT has_table_privilege(current_user, 'public.sessions', 'INSERT')
           OR NOT has_table_privilege(current_user, 'public.cache', 'UPDATE')
           OR has_table_privilege(current_user, 'public.migrations', 'SELECT,INSERT,UPDATE,DELETE,TRUNCATE,REFERENCES,TRIGGER')
           OR has_table_privilege(current_user, 'public.audit_events', 'UPDATE,DELETE,TRUNCATE')
           OR has_table_privilege(current_user, 'public.roles', 'INSERT,UPDATE,DELETE,TRUNCATE')
           OR has_table_privilege(current_user, embeddings_oid, 'SELECT,INSERT,UPDATE,DELETE,TRUNCATE,REFERENCES,TRIGGER') THEN
            RAISE EXCEPTION 'Laravel runtime grants are incomplete or too broad';
        END IF;
    ELSE
        IF NOT has_table_privilege(current_user, 'intelligence.document_embeddings', 'SELECT')
           OR NOT has_table_privilege(current_user, 'intelligence.document_embeddings', 'INSERT')
           OR NOT has_table_privilege(current_user, 'intelligence.document_embeddings', 'UPDATE')
           OR NOT has_table_privilege(current_user, 'intelligence.document_embeddings', 'DELETE')
           OR EXISTS (SELECT 1 FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
                      WHERE n.nspname = 'public' AND c.relkind IN ('r','p','v','m','f')
                        AND has_table_privilege(current_user, c.oid, 'SELECT,INSERT,UPDATE,DELETE,TRUNCATE,REFERENCES,TRIGGER')) THEN
            RAISE EXCEPTION 'AI grants are incomplete or expose business relations';
        END IF;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_extension WHERE extname = 'vector') THEN
        RAISE EXCEPTION 'pgvector is not installed';
    END IF;
END $$;
SELECT current_database() AS database_name, current_user AS runtime_role,
       (SELECT extversion FROM pg_extension WHERE extname = 'vector') AS vector_version;
SELECT '[1,0]'::public.vector OPERATOR(public.<=>) '[1,0]'::public.vector AS vector_distance;
COMMIT;
-- This check is not a substitute for full grants review or application auth tests.
-- Connect using sslmode=verify-full and a trusted CA; a SQL check alone cannot
-- prove client-side certificate verification through a managed proxy.
