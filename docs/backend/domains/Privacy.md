# Privacy — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## ConsentManagement

Implementation boundary: `services/api/app/Modules/Privacy/ConsentManagement`.
Owned table definitions: consent_grants (SL-DB-200), consent_scopes (SL-DB-201), consent_events (SL-DB-202), consent_versions (SL-DB-275), consent_directives (SL-DB-276)

| Operation ID | Method/path                         | Purpose                          |
| ------------ | ----------------------------------- | -------------------------------- |
| SL-API-602   | `GET /api/v1/consents`              | List scoped records              |
| SL-API-603   | `GET /api/v1/consents/{id}`         | Read scoped record               |
| SL-API-604   | `POST /api/v1/consents`             | Create authorized record/request |
| SL-API-605   | `POST /api/v1/consents/{id}/deny`   | {id}/deny                        |
| SL-API-606   | `POST /api/v1/consents/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AccessGrants

Implementation boundary: `services/api/app/Modules/Privacy/AccessGrants`.
Owned table definitions: No own table. Uses consent_grants (SL-DB-200).

A read view. `ConsentManagement` makes every change. See [MO-05](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-607   | `GET /api/v1/privacy/access-grants`              | List scoped records              |
| SL-API-608   | `GET /api/v1/privacy/access-grants/{id}`         | Read scoped record               |
| SL-API-609   | `POST /api/v1/privacy/access-grants`             | Create authorized record/request |
| SL-API-610   | `POST /api/v1/privacy/access-grants/{id}/revoke` | {id}/revoke                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## RecordSharing

Implementation boundary: `services/api/app/Modules/Privacy/RecordSharing`.
Owned table definitions: share_links (SL-DB-203), share_link_records (SL-DB-204)

| Operation ID | Method/path                              | Purpose                          |
| ------------ | ---------------------------------------- | -------------------------------- |
| SL-API-611   | `GET /api/v1/record-shares`              | List scoped records              |
| SL-API-612   | `GET /api/v1/record-shares/{id}`         | Read scoped record               |
| SL-API-613   | `POST /api/v1/record-shares`             | Create authorized record/request |
| SL-API-614   | `POST /api/v1/record-shares/{id}/revoke` | {id}/revoke                      |
| SL-API-615   | `POST /api/v1/record-shares/resolve`     | resolve                          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PrivacyPreferences

Implementation boundary: `services/api/app/Modules/Privacy/PrivacyPreferences`.
Owned table definitions: privacy_preferences (SL-DB-206)

| Operation ID | Method/path                                      | Purpose                           |
| ------------ | ------------------------------------------------ | --------------------------------- |
| SL-API-616   | `GET /api/v1/privacy/privacy-preferences`        | List scoped records               |
| SL-API-617   | `GET /api/v1/privacy/privacy-preferences/{id}`   | Read scoped record                |
| SL-API-618   | `POST /api/v1/privacy/privacy-preferences`       | Create authorized record/request  |
| SL-API-619   | `PATCH /api/v1/privacy/privacy-preferences/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DataSubjectRequests

Implementation boundary: `services/api/app/Modules/Privacy/DataSubjectRequests`.
Owned table definitions: data_subject_requests (SL-DB-207)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-620   | `GET /api/v1/privacy/data-subject-requests`                | List scoped records              |
| SL-API-621   | `GET /api/v1/privacy/data-subject-requests/{id}`           | Read scoped record               |
| SL-API-622   | `POST /api/v1/privacy/data-subject-requests`               | Create authorized record/request |
| SL-API-1022  | `POST /api/v1/privacy/data-subject-requests/{id}/complete` | Complete: data request           |
| SL-API-1023  | `POST /api/v1/privacy/data-subject-requests/{id}/refuse`   | Refuse: data request             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DataRetention

Implementation boundary: `services/api/app/Modules/Privacy/DataRetention`.
Owned table definitions: retention_rules (SL-DB-208), legal_holds (SL-DB-209)

| Operation ID | Method/path                                       | Purpose                 |
| ------------ | ------------------------------------------------- | ----------------------- |
| SL-API-623   | `GET /api/v1/privacy/data-retention`              | List scoped records     |
| SL-API-624   | `GET /api/v1/privacy/data-retention/{id}`         | Read scoped record      |
| SL-API-625   | `POST /api/v1/privacy/data-retention/{id}/review` | {id}/review             |
| SL-API-1024  | `POST /api/v1/privacy/data-retention`             | Create a retention rule |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
