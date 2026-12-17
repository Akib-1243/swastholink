# Platform — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Identity

Implementation boundary: `services/api/app/Modules/Platform/Identity`.
Owned table definitions: users (SL-DB-001), legacy_user_ids (SL-DB-243)

| Operation ID | Method/path                                   | Purpose                                                    |
| ------------ | --------------------------------------------- | ---------------------------------------------------------- |
| SL-API-001   | `GET /api/v1/identity/me`                     | me                                                         |
| SL-API-002   | `PATCH /api/v1/identity/me`                   | me                                                         |
| SL-API-727   | `GET /api/v1/identity/participations`         | List own patient, professional and workspace participation |
| SL-API-728   | `GET /api/v1/identity/accounts`               | Search accounts (administration)                           |
| SL-API-729   | `GET /api/v1/identity/accounts/{id}`          | Read one account (administration)                          |
| SL-API-730   | `POST /api/v1/identity/accounts/{id}/suspend` | Suspend an account                                         |
| SL-API-731   | `POST /api/v1/identity/accounts/{id}/restore` | Restore a suspended account                                |
| SL-API-732   | `GET /api/v1/identity/people/{id}`            | Read a person with possible duplicates                     |
| SL-API-733   | `POST /api/v1/identity/people/{id}/reconcile` | Join a duplicate account to a person                       |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Authentication

Implementation boundary: `services/api/app/Modules/Platform/Authentication`.
Owned table definitions: account_tokens (SL-DB-003), mfa_methods (SL-DB-241), mfa_recovery_codes (SL-DB-242)

| Operation ID | Method/path                                | Purpose                                        |
| ------------ | ------------------------------------------ | ---------------------------------------------- |
| SL-API-003   | `POST /api/v1/auth/register`               | register                                       |
| SL-API-004   | `POST /api/v1/auth/login`                  | login                                          |
| SL-API-005   | `GET /api/v1/auth/session`                 | session                                        |
| SL-API-006   | `POST /api/v1/auth/logout`                 | logout                                         |
| SL-API-007   | `POST /api/v1/auth/password/forgot`        | password/forgot                                |
| SL-API-008   | `POST /api/v1/auth/password/reset`         | password/reset                                 |
| SL-API-009   | `POST /api/v1/auth/email/verify`           | email/verify                                   |
| SL-API-010   | `POST /api/v1/auth/email/resend`           | email/resend                                   |
| SL-API-734   | `POST /api/v1/auth/confirm-password`       | Confirm the password before a sensitive action |
| SL-API-735   | `PUT /api/v1/auth/password`                | Change own password                            |
| SL-API-736   | `POST /api/v1/auth/email/change`           | Start an email change                          |
| SL-API-737   | `POST /api/v1/auth/email/change/confirm`   | Confirm an email change; signs out             |
| SL-API-738   | `GET /api/v1/auth/sessions`                | List own sessions                              |
| SL-API-739   | `POST /api/v1/auth/sessions/revoke-others` | End all other own sessions                     |
| SL-API-740   | `DELETE /api/v1/auth/sessions/{id}`        | End one own session                            |
| SL-API-741   | `GET /api/v1/auth/login-history`           | List own sign-in history                       |
| SL-API-742   | `GET /api/v1/auth/devices`                 | List own devices                               |
| SL-API-743   | `DELETE /api/v1/auth/devices/{id}`         | Remove one own device                          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Authorization

Implementation boundary: `services/api/app/Modules/Platform/Authorization`.
Owned table definitions: roles (SL-DB-004), capabilities (SL-DB-005), role_capabilities (SL-DB-006), user_roles (SL-DB-007), membership_roles (SL-DB-011), break_glass_accesses (SL-DB-245), temporary_access_grants (SL-DB-246)

| Operation ID | Method/path                                                       | Purpose                                |
| ------------ | ----------------------------------------------------------------- | -------------------------------------- |
| SL-API-011   | `GET /api/v1/authorization/capabilities`                          | capabilities                           |
| SL-API-012   | `GET /api/v1/authorization/workspaces/{workspaceId}/capabilities` | workspaces/{workspaceId}/capabilities  |
| SL-API-744   | `GET /api/v1/authorization/permissions`                           | Read the role and permission catalogue |
| SL-API-745   | `GET /api/v1/authorization/accounts/{id}/roles`                   | List an account's roles                |
| SL-API-746   | `POST /api/v1/authorization/accounts/{id}/roles/grant`            | Grant a role                           |
| SL-API-747   | `POST /api/v1/authorization/accounts/{id}/roles/revoke`           | Remove a role                          |
| SL-API-748   | `GET /api/v1/authorization/emergency-access`                      | List emergency access for review       |
| SL-API-749   | `POST /api/v1/authorization/emergency-access`                     | Open emergency access                  |
| SL-API-750   | `POST /api/v1/authorization/emergency-access/{id}/end`            | End emergency access                   |
| SL-API-751   | `GET /api/v1/authorization/temporary-access`                      | List temporary access in a workspace   |
| SL-API-752   | `POST /api/v1/authorization/temporary-access`                     | Grant temporary access                 |
| SL-API-753   | `POST /api/v1/authorization/temporary-access/{id}/revoke`         | End temporary access early             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AccessManagement

Implementation boundary: `services/api/app/Modules/Platform/AccessManagement`.
Owned table definitions: access_reviews (SL-DB-014)

Opening and ending emergency or temporary access is served under Authorization. This module adds regular access reviews. See [MO-02](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                       | Purpose                  |
| ------------ | ------------------------------------------------- | ------------------------ |
| SL-API-013   | `GET /api/v1/authorization/access-reviews`        | List access reviews      |
| SL-API-014   | `GET /api/v1/authorization/access-reviews/{id}`   | Read one access review   |
| SL-API-015   | `POST /api/v1/authorization/access-reviews`       | Record an access review  |
| SL-API-016   | `PATCH /api/v1/authorization/access-reviews/{id}` | Correct an access review |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Participation

Implementation boundary: `services/api/app/Modules/Platform/Participation`.
Owned table definitions: No own table. Read from patients (SL-DB-021), professionals (SL-DB-023) and memberships (SL-DB-010). Creating or changing a participation saves the person's own patient or professional profile. Joining a workspace still needs an invitation.

All planned operations here are served by Identity, onboarding, Patients, Professionals and Memberships, so this module has no route of its own.

| Operation ID | Method/path                                 | Purpose                                        |
| ------------ | ------------------------------------------- | ---------------------------------------------- |
| SL-API-017   | `GET /api/v1/platform/participation`        | Replaced by SL-API-727                         |
| SL-API-018   | `GET /api/v1/platform/participation/{id}`   | Replaced by SL-API-026, SL-API-056, SL-API-070 |
| SL-API-019   | `POST /api/v1/platform/participation`       | Replaced by SL-API-777, SL-API-778             |
| SL-API-020   | `PATCH /api/v1/platform/participation/{id}` | Replaced by SL-API-058, SL-API-072             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Organizations

Implementation boundary: `services/api/app/Modules/Platform/Organizations`.
Owned table definitions: organizations (SL-DB-008), departments (SL-DB-090)

See [MO-01](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                                            | Purpose                                |
| ------------ | ---------------------------------------------------------------------- | -------------------------------------- |
| SL-API-021   | `GET /api/v1/platform/organizations`                                   | List scoped records                    |
| SL-API-022   | `GET /api/v1/platform/organizations/{id}`                              | Read scoped record                     |
| SL-API-023   | `POST /api/v1/platform/organizations`                                  | Create authorized record/request       |
| SL-API-024   | `PATCH /api/v1/platform/organizations/{id}`                            | Update allowlisted mutable fields      |
| SL-API-754   | `GET /api/v1/platform/organization-directory`                          | Search organizations (administration)  |
| SL-API-755   | `GET /api/v1/platform/organization-directory/{id}`                     | Read one organization (administration) |
| SL-API-756   | `POST /api/v1/platform/organizations/{id}/suspend`                     | Suspend an organization                |
| SL-API-757   | `POST /api/v1/platform/organizations/{id}/restore`                     | Restore an organization                |
| SL-API-758   | `POST /api/v1/platform/organizations/{id}/transfer`                    | Move ownership to another member       |
| SL-API-759   | `GET /api/v1/platform/organizations/{id}/departments`                  | List departments                       |
| SL-API-760   | `POST /api/v1/platform/organizations/{id}/departments`                 | Add a department                       |
| SL-API-761   | `PATCH /api/v1/platform/organizations/{id}/departments/{departmentId}` | Edit a department                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Memberships

Implementation boundary: `services/api/app/Modules/Platform/Memberships`.
Owned table definitions: memberships (SL-DB-010), membership_invitations (SL-DB-251)

| Operation ID | Method/path                                | Purpose                          |
| ------------ | ------------------------------------------ | -------------------------------- |
| SL-API-025   | `GET /api/v1/memberships`                  | List scoped records              |
| SL-API-026   | `GET /api/v1/memberships/{id}`             | Read scoped record               |
| SL-API-027   | `POST /api/v1/memberships`                 | Create authorized record/request |
| SL-API-028   | `POST /api/v1/memberships/{id}/revoke`     | {id}/revoke                      |
| SL-API-762   | `POST /api/v1/memberships/{id}/suspend`    | Suspend a member                 |
| SL-API-763   | `POST /api/v1/memberships/{id}/reactivate` | Reactivate a member              |
| SL-API-764   | `POST /api/v1/memberships/{id}/leave`      | Leave a workspace                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Invitations

Implementation boundary: `services/api/app/Modules/Platform/Invitations`.
Owned table definitions: No own table. Uses membership_invitations (SL-DB-251).

Its operations are built in `Platform/Memberships`. See [MO-03](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                        | Purpose                  |
| ------------ | -------------------------------------------------- | ------------------------ |
| SL-API-029   | `GET /api/v1/platform/invitations`                 | Replaced by SL-API-765   |
| SL-API-030   | `GET /api/v1/memberships/invitations/{id}`         | Read one invitation      |
| SL-API-031   | `POST /api/v1/platform/invitations`                | Replaced by SL-API-766   |
| SL-API-032   | `POST /api/v1/platform/invitations/{id}/accept`    | Replaced by SL-API-767   |
| SL-API-033   | `POST /api/v1/platform/invitations/{id}/revoke`    | Replaced by SL-API-768   |
| SL-API-765   | `GET /api/v1/memberships/invitations`              | List open invitations    |
| SL-API-766   | `POST /api/v1/memberships/invitations`             | Invite a member by email |
| SL-API-767   | `POST /api/v1/memberships/invitations/accept`      | Accept an invitation     |
| SL-API-768   | `POST /api/v1/memberships/invitations/{id}/revoke` | Cancel an invitation     |
| SL-API-838   | `GET /api/v1/memberships/invitations/received`     | List or read received    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Workspaces

Implementation boundary: `services/api/app/Modules/Platform/Workspaces`.
Owned table definitions: workspaces (SL-DB-009)

| Operation ID | Method/path                                           | Purpose                                           |
| ------------ | ----------------------------------------------------- | ------------------------------------------------- |
| SL-API-034   | `GET /api/v1/workspaces`                              | List scoped records                               |
| SL-API-035   | `GET /api/v1/workspaces/{id}`                         | Read scoped record                                |
| SL-API-036   | `PATCH /api/v1/workspaces/{id}`                       | {id}                                              |
| SL-API-769   | `POST /api/v1/platform/organizations/{id}/workspaces` | Add a workspace to an organization                |
| SL-API-770   | `GET /api/v1/workspaces/{id}/operating-structure`     | Read the organization, workspaces and departments |
| SL-API-771   | `POST /api/v1/workspaces/{id}/suspend`                | Suspend a workspace                               |
| SL-API-772   | `POST /api/v1/workspaces/{id}/restore`                | Restore a workspace                               |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Locations

Implementation boundary: `services/api/app/Modules/Platform/Locations`.
Owned table definitions: locations (SL-DB-017)

| Operation ID | Method/path                             | Purpose             |
| ------------ | --------------------------------------- | ------------------- |
| SL-API-037   | `GET /api/v1/platform/locations`        | List scoped records |
| SL-API-038   | `GET /api/v1/platform/locations/{id}`   | Read scoped record  |
| SL-API-839   | `POST /api/v1/platform/locations`       | Create a location   |
| SL-API-840   | `PATCH /api/v1/platform/locations/{id}` | Change a location   |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Configuration

Implementation boundary: `services/api/app/Modules/Platform/Configuration`.
Owned table definitions: workspace_settings (SL-DB-018), idempotency_keys (SL-DB-248), feature_flags (SL-DB-249), maintenance_windows (SL-DB-250)

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-039   | `GET /api/v1/platform/configuration`        | List scoped records               |
| SL-API-040   | `GET /api/v1/platform/configuration/{id}`   | Read scoped record                |
| SL-API-041   | `POST /api/v1/platform/configuration`       | Create authorized record/request  |
| SL-API-042   | `PATCH /api/v1/platform/configuration/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## MasterData

Implementation boundary: `services/api/app/Modules/Platform/MasterData`.
Owned table definitions: master_data_entries (SL-DB-019), administrative_areas (SL-DB-252)

| Operation ID | Method/path                               | Purpose                    |
| ------------ | ----------------------------------------- | -------------------------- |
| SL-API-043   | `GET /api/v1/platform/master-data`        | List scoped records        |
| SL-API-044   | `GET /api/v1/platform/master-data/{id}`   | Read scoped record         |
| SL-API-841   | `POST /api/v1/platform/master-data`       | Create a master data entry |
| SL-API-842   | `PATCH /api/v1/platform/master-data/{id}` | Change a master data entry |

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
Owned table definitions: devices (SL-DB-247); security activity is read from audit_events (SL-DB-013)

All planned operations here are served by Authentication and Audit, so this module has no route of its own. It keeps the device and security-event rules those modules use.

| Operation ID | Method/path                                           | Purpose                |
| ------------ | ----------------------------------------------------- | ---------------------- |
| SL-API-050   | `GET /api/v1/platform/security/events`                | Replaced by SL-API-773 |
| SL-API-051   | `GET /api/v1/platform/security/sessions`              | Replaced by SL-API-738 |
| SL-API-052   | `POST /api/v1/platform/security/sessions/{id}/revoke` | Replaced by SL-API-740 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Audit

Implementation boundary: `services/api/app/Modules/Platform/Audit`.
Owned table definitions: audit_events (SL-DB-013), audit_checkpoints (SL-DB-244)

| Operation ID | Method/path                                            | Purpose                             |
| ------------ | ------------------------------------------------------ | ----------------------------------- |
| SL-API-053   | `GET /api/v1/audit-events`                             | List scoped records                 |
| SL-API-054   | `GET /api/v1/audit-events/{id}`                        | Read scoped record                  |
| SL-API-773   | `GET /api/v1/account/security-activity`                | List own security activity          |
| SL-API-774   | `GET /api/v1/identity/accounts/{id}/security-activity` | List an account's security activity |
| SL-API-775   | `GET /api/v1/audit-events/history`                     | List who used one record            |
| SL-API-776   | `GET /api/v1/audit-events/export`                      | Export audit events as CSV text     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
