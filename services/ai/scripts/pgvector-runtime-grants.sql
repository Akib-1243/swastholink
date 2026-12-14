-- Run with psql as migration owner AFTER pgvector-schema.sql.
-- Supply -v ai_role=<reviewed existing non-owner login role>.
-- Review PUBLIC and inherited privileges; do not use a Neon owner or neon_superuser.
\set ON_ERROR_STOP on
SELECT current_database() AS db_name \gset
BEGIN;
SELECT set_config('swastholink.grant_role', :'ai_role', true);
DO $$
DECLARE target_role pg_roles%ROWTYPE;
BEGIN
    SELECT * INTO target_role FROM pg_roles
    WHERE rolname = current_setting('swastholink.grant_role');
    IF NOT FOUND OR NOT target_role.rolcanlogin OR target_role.rolsuper
       OR target_role.rolcreatedb OR target_role.rolcreaterole
       OR target_role.rolreplication OR target_role.rolbypassrls
       OR target_role.rolname = current_user
       OR EXISTS (SELECT 1 FROM pg_auth_members WHERE member = target_role.oid)
       OR EXISTS (SELECT 1 FROM pg_database WHERE datname = current_database() AND datdba = target_role.oid)
       OR EXISTS (SELECT 1 FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
                  WHERE c.relowner = target_role.oid AND n.nspname IN ('public', 'intelligence'))
       OR has_schema_privilege(target_role.oid, 'public', 'CREATE') THEN
        RAISE EXCEPTION 'Grant target must be a restricted non-owner login without elevated membership or public schema CREATE';
    END IF;
END $$;
GRANT CONNECT ON DATABASE :"db_name" TO :"ai_role";
-- public contains the vector extension; schema USAGE is not table access.
GRANT USAGE ON SCHEMA public TO :"ai_role";
GRANT USAGE ON SCHEMA intelligence TO :"ai_role";
GRANT SELECT, INSERT, UPDATE, DELETE ON intelligence.document_embeddings TO :"ai_role";
COMMIT;
-- Verify absence of DDL and clinical table access before use.
