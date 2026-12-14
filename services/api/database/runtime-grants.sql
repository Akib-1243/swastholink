-- psql -X -v ON_ERROR_STOP=1 -v runtime_role=swastholink_runtime -f database/runtime-grants.sql
-- Connect as the migration owner to the intended isolated Neon database.
-- Create a separate non-owner LOGIN role first using reviewed role administration.
-- Do NOT use an elevated provider/dashboard owner as runtime_role.
\set ON_ERROR_STOP on
SELECT current_database() AS db_name \gset
BEGIN;
GRANT CONNECT ON DATABASE :"db_name" TO :"runtime_role";
GRANT USAGE ON SCHEMA public TO :"runtime_role";
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO :"runtime_role";
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO :"runtime_role";
-- Keep restrictions present in the existing local runtime grant script.
REVOKE INSERT, UPDATE, DELETE ON TABLE roles, capabilities, role_capabilities, organization_memberships FROM :"runtime_role";
REVOKE ALL ON TABLE migrations FROM :"runtime_role";
REVOKE UPDATE, DELETE ON TABLE audit_events FROM :"runtime_role";
COMMIT;
-- Verify role memberships/ownership, absence of DDL privileges and exact grants.
-- Reapply reviewed grants after new migrations, never from HTTP startup.
