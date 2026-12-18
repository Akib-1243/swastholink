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

Marking an owner's notification as read records its first read time and one audit event in the same transaction. Requests to repeat the action keep the original time and do not add another event.
Owned table definitions: notifications (SL-DB-231), notification_deliveries (SL-DB-279), outbox_events (SL-DB-280)

| Operation ID | Method/path                                            | Purpose             |
| ------------ | ------------------------------------------------------ | ------------------- |
| SL-API-704   | `GET /api/v1/shared-services/notifications`            | List scoped records |
| SL-API-705   | `GET /api/v1/shared-services/notifications/{id}`       | Read scoped record  |
| SL-API-706   | `POST /api/v1/shared-services/notifications/{id}/read` | Mark as read        |

Served since 2026-12-16 for notifications inside the product. A user sees only their own; no consent is needed.

Only `NotificationService` writes a notification, inside the transaction of the change. The messages are the cases of `NotificationTemplate`; a message never names a person or a health detail.

| Event                                                 | Who is told                          | Category       |
| ----------------------------------------------------- | ------------------------------------ | -------------- |
| A provider asks for consent                           | The patient                          | `security`     |
| The patient accepts or denies that request            | The person who asked                 | `security`     |
| Appointment booked, confirmed, rescheduled, cancelled | The patient, if they have an account | `appointments` |

`security` messages cannot be turned off. Revoking consent tells nobody yet. Email, SMS, settings and the end of retention are not built, so `notification_deliveries` and `outbox_events` have no migration.

## Messaging

Implementation boundary: `services/api/app/Modules/SharedServices/Messaging`.
Owned table definitions: message_threads (SL-DB-232), message_participants (SL-DB-233), messages (SL-DB-234), message_attachments (SL-DB-281)

| Operation ID | Method/path                                            | Purpose               |
| ------------ | ------------------------------------------------------ | --------------------- |
| SL-API-707   | `GET /api/v1/shared-services/messaging`                | List scoped records   |
| SL-API-708   | `GET /api/v1/shared-services/messaging/{id}`           | Read scoped record    |
| SL-API-709   | `POST /api/v1/shared-services/messaging`               | Read projection       |
| SL-API-1056  | `GET /api/v1/shared-services/messaging/{id}/messages`  | List or read messages |
| SL-API-1057  | `POST /api/v1/shared-services/messaging/{id}/messages` | Create messages       |
| SL-API-1058  | `POST /api/v1/shared-services/messaging/{id}/close`    | Close: conversation   |
| SL-API-1059  | `POST /api/v1/shared-services/messaging/{id}/leave`    | Leave: conversation   |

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

| Operation ID | Method/path                                                          | Purpose                          |
| ------------ | -------------------------------------------------------------------- | -------------------------------- |
| SL-API-716   | `GET /api/v1/shared-services/workflow`                               | List scoped records              |
| SL-API-717   | `GET /api/v1/shared-services/workflow/{id}`                          | Read scoped record               |
| SL-API-718   | `POST /api/v1/shared-services/workflow`                              | Create authorized record/request |
| SL-API-1060  | `POST /api/v1/shared-services/workflow/{id}/cancel`                  | Cancel: workflow                 |
| SL-API-1061  | `POST /api/v1/shared-services/workflow/{id}/steps/{stepId}/complete` | Complete: steps                  |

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
| SL-API-1062  | `POST /api/v1/shared-services/webhooks/{id}/enable`        | Enable: webhook                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Support

Implementation boundary: `services/api/app/Modules/SharedServices/Support`.
Owned table definitions: support_tickets (SL-DB-239), support_messages (SL-DB-240), contact_messages (SL-DB-283)

| Operation ID | Method/path                                                                | Purpose                          |
| ------------ | -------------------------------------------------------------------------- | -------------------------------- |
| SL-API-724   | `GET /api/v1/shared-services/support`                                      | List scoped records              |
| SL-API-725   | `GET /api/v1/shared-services/support/{id}`                                 | Read scoped record               |
| SL-API-726   | `POST /api/v1/shared-services/support`                                     | Create authorized record/request |
| SL-API-1063  | `POST /api/v1/shared-services/support/{id}/escalate`                       | Escalate: support ticket         |
| SL-API-1064  | `POST /api/v1/shared-services/support/{id}/resolve`                        | Resolve: support ticket          |
| SL-API-1065  | `POST /api/v1/shared-services/support/{id}/close`                          | Close: support ticket            |
| SL-API-1066  | `POST /api/v1/shared-services/support/{id}/messages`                       | Create messages                  |
| SL-API-1067  | `POST /api/v1/shared-services/support/contact-messages`                    | Create contact messages          |
| SL-API-1068  | `GET /api/v1/shared-services/support/contact-messages`                     | List or read contact messages    |
| SL-API-1069  | `POST /api/v1/shared-services/support/contact-messages/{messageId}/handle` | Handle: contact messages         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
