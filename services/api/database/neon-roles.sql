-- One-time bootstrap for the dedicated synthetic Neon project, database neondb.
-- Run as neondb_owner in the Neon SQL Editor with branch production selected.
-- Intentionally fails if roles already exist: review existing roles rather than
-- silently granting/revoking membership or resetting their passwords.
-- New LOGIN roles have no password until set securely through psql \password.
BEGIN;
DO $$ BEGIN
    IF current_database() <> 'neondb' OR current_user <> 'neondb_owner' THEN
        RAISE EXCEPTION 'Select neondb and its migration owner before bootstrap';
    END IF;
END $$;
CREATE ROLE swastholink_api LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
CREATE ROLE swastholink_ai LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
COMMIT;
-- Do not grant neon_superuser or object ownership to these roles.
-- No table access is granted by this file. Review inherited/PUBLIC privileges.
-- Run existing Laravel migrations, runtime-grants.sql, and AI schema/grants
-- as the owner, using the instructions in docs/development/DEPLOYMENT_GUIDE.md.
