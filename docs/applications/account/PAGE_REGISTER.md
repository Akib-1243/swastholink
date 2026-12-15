# Account — page completion register

Source-derived page requirements remain in [application specification](../ACCOUNT_SPECIFICATION.md). Machine-readable [page records](pages.json) retain source sections, fields/actions, access and candidate API links. Literal segment matches are search suggestions only, not authorization or approved bindings. Each page requires approved exact fields, validations, action transitions, API binding, permission and tests before release.

| ID                | Mounted path                       | Candidate read operations (unapproved)                                                         |
| ----------------- | ---------------------------------- | ---------------------------------------------------------------------------------------------- |
| SL-PG-ACCOUNT-001 | `/account`                         | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-002 | `/account/access`                  | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-003 | `/account/connected-apps`          | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-004 | `/account/forgot-password`         | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-005 | `/account/identity`                | SL-API-001                                                                                     |
| SL-PG-ACCOUNT-006 | `/account/invitations`             | SL-API-029, SL-API-030                                                                         |
| SL-PG-ACCOUNT-007 | `/account/login`                   | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-008 | `/account/memberships`             | SL-API-025, SL-API-026                                                                         |
| SL-PG-ACCOUNT-009 | `/account/mfa`                     | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-010 | `/account/notifications`           | SL-API-704, SL-API-705                                                                         |
| SL-PG-ACCOUNT-011 | `/account/onboarding/account-type` | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-012 | `/account/onboarding/complete`     | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-013 | `/account/onboarding/identity`     | SL-API-001                                                                                     |
| SL-PG-ACCOUNT-014 | `/account/onboarding/organization` | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-015 | `/account/onboarding/patient`      | SL-API-666                                                                                     |
| SL-PG-ACCOUNT-016 | `/account/onboarding/professional` | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-017 | `/account/onboarding/provider`     | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-018 | `/account/organizations`           | SL-API-021, SL-API-022                                                                         |
| SL-PG-ACCOUNT-019 | `/account/overview`                | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-020 | `/account/participation`           | SL-API-017, SL-API-018                                                                         |
| SL-PG-ACCOUNT-021 | `/account/preferences`             | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-022 | `/account/privacy`                 | SL-API-607, SL-API-608, SL-API-616, SL-API-617, SL-API-620, SL-API-621, SL-API-623, SL-API-624 |
| SL-PG-ACCOUNT-023 | `/account/profile`                 | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-024 | `/account/register`                | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-025 | `/account/reset-password`          | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-026 | `/account/security`                | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-027 | `/account/security/activity`       | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-028 | `/account/security/authenticator`  | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-029 | `/account/security/backup-codes`   | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-030 | `/account/security/devices`        | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-031 | `/account/security/mfa`            | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-032 | `/account/security/password`       | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-033 | `/account/security/recovery`       | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-034 | `/account/security/sessions`       | SL-API-051                                                                                     |
| SL-PG-ACCOUNT-035 | `/account/verification`            | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-036 | `/account/verify-email`            | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-037 | `/account/verify-otp`              | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-038 | `/account/verify-phone`            | Unresolved; static or API decision required                                                    |
| SL-PG-ACCOUNT-039 | `/account/welcome`                 | Unresolved; static or API decision required                                                    |
