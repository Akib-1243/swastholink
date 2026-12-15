# Platform — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Identity

Implementation boundary: `services/api/app/Modules/Platform/Identity`.
Owned table definitions: users (SL-DB-001)

| Operation ID | Method/path                 | Purpose |
| ------------ | --------------------------- | ------- |
| SL-API-001   | `GET /api/v1/identity/me`   | me      |
| SL-API-002   | `PATCH /api/v1/identity/me` | me      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Authentication

Implementation boundary: `services/api/app/Modules/Platform/Authentication`.
Owned table definitions: user_sessions (SL-DB-002), account_tokens (SL-DB-003)

| Operation ID | Method/path                         | Purpose         |
| ------------ | ----------------------------------- | --------------- |
| SL-API-003   | `POST /api/v1/auth/register`        | register        |
| SL-API-004   | `POST /api/v1/auth/login`           | login           |
| SL-API-005   | `GET /api/v1/auth/session`          | session         |
| SL-API-006   | `POST /api/v1/auth/logout`          | logout          |
| SL-API-007   | `POST /api/v1/auth/password/forgot` | password/forgot |
| SL-API-008   | `POST /api/v1/auth/password/reset`  | password/reset  |
| SL-API-009   | `POST /api/v1/auth/email/verify`    | email/verify    |
| SL-API-010   | `POST /api/v1/auth/email/resend`    | email/resend    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Authorization

Implementation boundary: `services/api/app/Modules/Platform/Authorization`.
Owned table definitions: roles (SL-DB-004), capabilities (SL-DB-005), role_capabilities (SL-DB-006), user_roles (SL-DB-007), membership_roles (SL-DB-011)

| Operation ID | Method/path                                                       | Purpose                               |
| ------------ | ----------------------------------------------------------------- | ------------------------------------- |
| SL-API-011   | `GET /api/v1/authorization/capabilities`                          | capabilities                          |
| SL-API-012   | `GET /api/v1/authorization/workspaces/{workspaceId}/capabilities` | workspaces/{workspaceId}/capabilities |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AccessManagement

Implementation boundary: `services/api/app/Modules/Platform/AccessManagement`.
Owned table definitions: access_reviews (SL-DB-014)

| Operation ID | Method/path                                     | Purpose                           |
| ------------ | ----------------------------------------------- | --------------------------------- |
| SL-API-013   | `GET /api/v1/platform/access-management`        | List scoped records               |
| SL-API-014   | `GET /api/v1/platform/access-management/{id}`   | Read scoped record                |
| SL-API-015   | `POST /api/v1/platform/access-management`       | Create authorized record/request  |
| SL-API-016   | `PATCH /api/v1/platform/access-management/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Participation

Implementation boundary: `services/api/app/Modules/Platform/Participation`.
Owned table definitions: participations (SL-DB-015)

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-017   | `GET /api/v1/platform/participation`        | List scoped records               |
| SL-API-018   | `GET /api/v1/platform/participation/{id}`   | Read scoped record                |
| SL-API-019   | `POST /api/v1/platform/participation`       | Create authorized record/request  |
| SL-API-020   | `PATCH /api/v1/platform/participation/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Organizations

Implementation boundary: `services/api/app/Modules/Platform/Organizations`.
Owned table definitions: organizations (SL-DB-008)

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-021   | `GET /api/v1/platform/organizations`        | List scoped records               |
| SL-API-022   | `GET /api/v1/platform/organizations/{id}`   | Read scoped record                |
| SL-API-023   | `POST /api/v1/platform/organizations`       | Create authorized record/request  |
| SL-API-024   | `PATCH /api/v1/platform/organizations/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Memberships

Implementation boundary: `services/api/app/Modules/Platform/Memberships`.
Owned table definitions: memberships (SL-DB-010)

| Operation ID | Method/path                            | Purpose                          |
| ------------ | -------------------------------------- | -------------------------------- |
| SL-API-025   | `GET /api/v1/memberships`              | List scoped records              |
| SL-API-026   | `GET /api/v1/memberships/{id}`         | Read scoped record               |
| SL-API-027   | `POST /api/v1/memberships`             | Create authorized record/request |
| SL-API-028   | `POST /api/v1/memberships/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Invitations

Implementation boundary: `services/api/app/Modules/Platform/Invitations`.
Owned table definitions: invitations (SL-DB-016)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-029   | `GET /api/v1/platform/invitations`              | List scoped records              |
| SL-API-030   | `GET /api/v1/platform/invitations/{id}`         | Read scoped record               |
| SL-API-031   | `POST /api/v1/platform/invitations`             | Create authorized record/request |
| SL-API-032   | `POST /api/v1/platform/invitations/{id}/accept` | {id}/accept                      |
| SL-API-033   | `POST /api/v1/platform/invitations/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Workspaces

Implementation boundary: `services/api/app/Modules/Platform/Workspaces`.
Owned table definitions: workspaces (SL-DB-009)

| Operation ID | Method/path                     | Purpose             |
| ------------ | ------------------------------- | ------------------- |
| SL-API-034   | `GET /api/v1/workspaces`        | List scoped records |
| SL-API-035   | `GET /api/v1/workspaces/{id}`   | Read scoped record  |
| SL-API-036   | `PATCH /api/v1/workspaces/{id}` | {id}                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Locations

Implementation boundary: `services/api/app/Modules/Platform/Locations`.
Owned table definitions: locations (SL-DB-017)

| Operation ID | Method/path                           | Purpose             |
| ------------ | ------------------------------------- | ------------------- |
| SL-API-037   | `GET /api/v1/platform/locations`      | List scoped records |
| SL-API-038   | `GET /api/v1/platform/locations/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Configuration

Implementation boundary: `services/api/app/Modules/Platform/Configuration`.
Owned table definitions: workspace_settings (SL-DB-018)

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-039   | `GET /api/v1/platform/configuration`        | List scoped records               |
| SL-API-040   | `GET /api/v1/platform/configuration/{id}`   | Read scoped record                |
| SL-API-041   | `POST /api/v1/platform/configuration`       | Create authorized record/request  |
| SL-API-042   | `PATCH /api/v1/platform/configuration/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MasterData

Implementation boundary: `services/api/app/Modules/Platform/MasterData`.
Owned table definitions: master_data_entries (SL-DB-019)

| Operation ID | Method/path                             | Purpose             |
| ------------ | --------------------------------------- | ------------------- |
| SL-API-043   | `GET /api/v1/platform/master-data`      | List scoped records |
| SL-API-044   | `GET /api/v1/platform/master-data/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Verification

Implementation boundary: `services/api/app/Modules/Platform/Verification`.
Owned table definitions: verification_requests (SL-DB-012)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-045   | `GET /api/v1/verification-requests`               | List scoped records              |
| SL-API-046   | `GET /api/v1/verification-requests/{id}`          | Read scoped record               |
| SL-API-047   | `POST /api/v1/verification-requests`              | Create authorized record/request |
| SL-API-048   | `POST /api/v1/verification-requests/{id}/approve` | {id}/approve                     |
| SL-API-049   | `POST /api/v1/verification-requests/{id}/reject`  | {id}/reject                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Security

Implementation boundary: `services/api/app/Modules/Platform/Security`.
Owned table definitions: security_events (SL-DB-020)

| Operation ID | Method/path                                           | Purpose              |
| ------------ | ----------------------------------------------------- | -------------------- |
| SL-API-050   | `GET /api/v1/platform/security/events`                | events               |
| SL-API-051   | `GET /api/v1/platform/security/sessions`              | sessions             |
| SL-API-052   | `POST /api/v1/platform/security/sessions/{id}/revoke` | sessions/{id}/revoke |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Audit

Implementation boundary: `services/api/app/Modules/Platform/Audit`.
Owned table definitions: audit_events (SL-DB-013)

| Operation ID | Method/path                     | Purpose             |
| ------------ | ------------------------------- | ------------------- |
| SL-API-053   | `GET /api/v1/audit-events`      | List scoped records |
| SL-API-054   | `GET /api/v1/audit-events/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
