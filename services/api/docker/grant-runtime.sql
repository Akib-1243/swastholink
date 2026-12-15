-- Local synthetic stack only. The HTTP processes never receive the migration password.
\set ON_ERROR_STOP on
\getenv runtime_password DB_RUNTIME_PASSWORD
BEGIN;
SELECT 'CREATE ROLE swastholink_runtime LOGIN'
WHERE NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'swastholink_runtime') \gexec
ALTER ROLE swastholink_runtime LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT NOREPLICATION NOBYPASSRLS PASSWORD :'runtime_password';
GRANT CONNECT ON DATABASE swastholink TO swastholink_runtime;
GRANT USAGE ON SCHEMA public TO swastholink_runtime;
GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO swastholink_runtime;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO swastholink_runtime;
REVOKE INSERT, UPDATE, DELETE ON TABLE roles, capabilities, role_capabilities, organization_memberships FROM swastholink_runtime;
REVOKE ALL ON TABLE migrations FROM swastholink_runtime;
REVOKE UPDATE, DELETE ON TABLE audit_events, audit_checkpoints, consent_events, patient_record_amendments FROM swastholink_runtime;
COMMIT;
