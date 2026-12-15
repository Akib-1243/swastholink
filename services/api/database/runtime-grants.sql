-- psql -X -v ON_ERROR_STOP=1 -v runtime_role=swastholink_api -f database/runtime-grants.sql
-- Connect as the migration owner to the intended isolated Neon database.
-- Create a separate non-owner LOGIN role first using reviewed role administration.
-- Do NOT use an elevated provider/dashboard owner as runtime_role.
\set ON_ERROR_STOP on
SELECT current_database() AS db_name \gset
BEGIN;
SELECT set_config('swastholink.grant_role', :'runtime_role', true);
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
GRANT CONNECT ON DATABASE :"db_name" TO :"runtime_role";
GRANT USAGE ON SCHEMA public TO :"runtime_role";
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO :"runtime_role";
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO :"runtime_role";
-- Keep restrictions present in the existing local runtime grant script.
REVOKE INSERT, UPDATE, DELETE ON TABLE roles, capabilities, role_capabilities, organization_memberships FROM :"runtime_role";
REVOKE ALL ON TABLE migrations FROM :"runtime_role";
REVOKE UPDATE, DELETE ON TABLE audit_events, audit_checkpoints, consent_events, patient_record_amendments FROM :"runtime_role";
COMMIT;
-- Verify role memberships/ownership, absence of DDL privileges and exact grants.
-- Reapply reviewed grants after new migrations, never from HTTP startup.
