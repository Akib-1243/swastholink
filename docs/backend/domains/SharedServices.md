# SharedServices — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Communication

Implementation boundary: `services/api/app/Modules/SharedServices/Communication`.
Owned table definitions: communication_preferences (SL-DB-230)

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-701   | `GET /api/v1/shared-services/communication`      | List scoped records              |
| SL-API-702   | `GET /api/v1/shared-services/communication/{id}` | Read scoped record               |
| SL-API-703   | `POST /api/v1/shared-services/communication`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Notifications

Implementation boundary: `services/api/app/Modules/SharedServices/Notifications`.
Owned table definitions: notifications (SL-DB-231), notification_deliveries (SL-DB-279), outbox_events (SL-DB-280)

| Operation ID | Method/path                                            | Purpose             |
| ------------ | ------------------------------------------------------ | ------------------- |
| SL-API-704   | `GET /api/v1/shared-services/notifications`            | List scoped records |
| SL-API-705   | `GET /api/v1/shared-services/notifications/{id}`       | Read scoped record  |
| SL-API-706   | `POST /api/v1/shared-services/notifications/{id}/read` | {id}/read           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Messaging

Implementation boundary: `services/api/app/Modules/SharedServices/Messaging`.
Owned table definitions: message_threads (SL-DB-232), message_participants (SL-DB-233), messages (SL-DB-234), message_attachments (SL-DB-281)

| Operation ID | Method/path                                  | Purpose             |
| ------------ | -------------------------------------------- | ------------------- |
| SL-API-707   | `GET /api/v1/shared-services/messaging`      | List scoped records |
| SL-API-708   | `GET /api/v1/shared-services/messaging/{id}` | Read scoped record  |
| SL-API-709   | `POST /api/v1/shared-services/messaging`     | Read projection     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## DocumentManagement

Implementation boundary: `services/api/app/Modules/SharedServices/DocumentManagement`.
Owned table definitions: documents (SL-DB-228), document_records (SL-DB-229), private_object_writes (SL-DB-282)

| Operation ID | Method/path                           | Purpose                          |
| ------------ | ------------------------------------- | -------------------------------- |
| SL-API-710   | `GET /api/v1/documents`               | List scoped records              |
| SL-API-711   | `GET /api/v1/documents/{id}`          | Read scoped record               |
| SL-API-712   | `POST /api/v1/documents`              | Create authorized record/request |
| SL-API-713   | `GET /api/v1/documents/{id}/download` | {id}/download                    |
| SL-API-714   | `POST /api/v1/documents/{id}/archive` | {id}/archive                     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Search

Implementation boundary: `services/api/app/Modules/SharedServices/Search`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                          | Purpose         |
| ------------ | ------------------------------------ | --------------- |
| SL-API-715   | `GET /api/v1/shared-services/search` | Read projection |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Workflow

Implementation boundary: `services/api/app/Modules/SharedServices/Workflow`.
Owned table definitions: workflow_instances (SL-DB-235), workflow_steps (SL-DB-236)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-716   | `GET /api/v1/shared-services/workflow`      | List scoped records              |
| SL-API-717   | `GET /api/v1/shared-services/workflow/{id}` | Read scoped record               |
| SL-API-718   | `POST /api/v1/shared-services/workflow`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Webhooks

Implementation boundary: `services/api/app/Modules/SharedServices/Webhooks`.
Owned table definitions: webhook_subscriptions (SL-DB-237), webhook_deliveries (SL-DB-238)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-719   | `GET /api/v1/shared-services/webhooks`                     | List scoped records              |
| SL-API-720   | `GET /api/v1/shared-services/webhooks/{id}`                | Read scoped record               |
| SL-API-721   | `POST /api/v1/shared-services/webhooks`                    | Create authorized record/request |
| SL-API-722   | `POST /api/v1/shared-services/webhooks/{id}/rotate-secret` | {id}/rotate secret               |
| SL-API-723   | `POST /api/v1/shared-services/webhooks/{id}/disable`       | {id}/disable                     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Support

Implementation boundary: `services/api/app/Modules/SharedServices/Support`.
Owned table definitions: support_tickets (SL-DB-239), support_messages (SL-DB-240), contact_messages (SL-DB-283)

| Operation ID | Method/path                                | Purpose                          |
| ------------ | ------------------------------------------ | -------------------------------- |
| SL-API-724   | `GET /api/v1/shared-services/support`      | List scoped records              |
| SL-API-725   | `GET /api/v1/shared-services/support/{id}` | Read scoped record               |
| SL-API-726   | `POST /api/v1/shared-services/support`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
