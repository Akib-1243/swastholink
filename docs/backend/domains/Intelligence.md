# Intelligence — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Conversations

Implementation boundary: `services/api/app/Modules/Intelligence/Conversations`.

`AiConversationController` continues to use the shared local synthetic service for list, detail and create. The archive endpoint uses the conversation state-change policy.
Owned table definitions: ai_conversations (SL-DB-191), ai_messages (SL-DB-192)

| Operation ID | Method/path                                            | Purpose                          |
| ------------ | ------------------------------------------------------ | -------------------------------- |
| SL-API-575   | `GET /api/v1/intelligence/conversations`               | List scoped records              |
| SL-API-576   | `GET /api/v1/intelligence/conversations/{id}`          | Read scoped record               |
| SL-API-577   | `POST /api/v1/intelligence/conversations`              | Create authorized record/request |
| SL-API-1014  | `POST /api/v1/intelligence/conversations/{id}/archive` | Archive: conversation            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Assistance

Implementation boundary: `services/api/app/Modules/Intelligence/Assistance`.
Owned table definitions: ai_requests (SL-DB-188), ai_request_sources (SL-DB-189), ai_outputs (SL-DB-190)

| Operation ID | Method/path                                 | Purpose           |
| ------------ | ------------------------------------------- | ----------------- |
| SL-API-578   | `POST /api/v1/assistance/explain-report`    | explain report    |
| SL-API-579   | `POST /api/v1/assistance/summarize-records` | summarize records |
| SL-API-580   | `POST /api/v1/assistance/messages`          | messages          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AssistedTasks

Implementation boundary: `services/api/app/Modules/Intelligence/AssistedTasks`.
Owned table definitions: ai_tasks (SL-DB-193)

The existing task list, detail and create routes use `IntelligenceRequestController` in this module. The document-extraction and local examples services retain their current request and access rules.

| Operation ID | Method/path                                              | Purpose                          |
| ------------ | -------------------------------------------------------- | -------------------------------- |
| SL-API-581   | `GET /api/v1/intelligence/assisted-tasks`                | List scoped records              |
| SL-API-582   | `GET /api/v1/intelligence/assisted-tasks/{id}`           | Read scoped record               |
| SL-API-583   | `POST /api/v1/intelligence/assisted-tasks`               | Create authorized record/request |
| SL-API-1015  | `POST /api/v1/intelligence/assisted-tasks/{id}/accept`   | Accept: assisted task            |
| SL-API-1016  | `POST /api/v1/intelligence/assisted-tasks/{id}/reject`   | Reject: assisted task            |
| SL-API-1017  | `POST /api/v1/intelligence/assisted-tasks/{id}/complete` | Complete: assisted task          |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AssistedWorkflows

Implementation boundary: `services/api/app/Modules/Intelligence/AssistedWorkflows`.
Owned table definitions: ai_workflows (SL-DB-194)

| Operation ID | Method/path                                                 | Purpose                          |
| ------------ | ----------------------------------------------------------- | -------------------------------- |
| SL-API-584   | `GET /api/v1/intelligence/assisted-workflows`               | List scoped records              |
| SL-API-585   | `GET /api/v1/intelligence/assisted-workflows/{id}`          | Read scoped record               |
| SL-API-586   | `POST /api/v1/intelligence/assisted-workflows`              | Create authorized record/request |
| SL-API-1018  | `POST /api/v1/intelligence/assisted-workflows/{id}/approve` | Approve: assisted workflow       |
| SL-API-1019  | `POST /api/v1/intelligence/assisted-workflows/{id}/retire`  | Retire: assisted workflow        |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## KnowledgeAccess

Implementation boundary: `services/api/app/Modules/Intelligence/KnowledgeAccess`.
Owned table definitions: knowledge_sources (SL-DB-195)

The existing list, detail and create routes use `KnowledgeSourceController` with the shared local synthetic service. Approve and retire continue to use the knowledge-source state-change policy.

| Operation ID | Method/path                                               | Purpose                          |
| ------------ | --------------------------------------------------------- | -------------------------------- |
| SL-API-587   | `GET /api/v1/intelligence/knowledge-access`               | List scoped records              |
| SL-API-588   | `GET /api/v1/intelligence/knowledge-access/{id}`          | Read scoped record               |
| SL-API-589   | `POST /api/v1/intelligence/knowledge-access`              | Create authorized record/request |
| SL-API-1020  | `POST /api/v1/intelligence/knowledge-access/{id}/approve` | Approve: knowledge source        |
| SL-API-1021  | `POST /api/v1/intelligence/knowledge-access/{id}/retire`  | Retire: knowledge source         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AISettings

Implementation boundary: `services/api/app/Modules/Intelligence/AISettings`.
Owned table definitions: ai_settings (SL-DB-196)

`AiSettingController` serves the existing settings routes. Reviews use the same local administrator policy and the same transaction lock as settings changes. Recording a review invalidates the setting's prior approval through `AiSettingState`.

| Operation ID | Method/path                                   | Purpose                           |
| ------------ | --------------------------------------------- | --------------------------------- |
| SL-API-590   | `GET /api/v1/intelligence/ai-settings`        | List scoped records               |
| SL-API-591   | `GET /api/v1/intelligence/ai-settings/{id}`   | Read scoped record                |
| SL-API-592   | `POST /api/v1/intelligence/ai-settings`       | Create authorized record/request  |
| SL-API-593   | `PATCH /api/v1/intelligence/ai-settings/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AIUsage

Implementation boundary: `services/api/app/Modules/Intelligence/AIUsage`.
Owned table definitions: ai_usage_events (SL-DB-197)

The registered controller serves the existing local synthetic usage history through the shared examples service.

| Operation ID | Method/path                              | Purpose             |
| ------------ | ---------------------------------------- | ------------------- |
| SL-API-594   | `GET /api/v1/intelligence/ai-usage`      | List scoped records |
| SL-API-595   | `GET /api/v1/intelligence/ai-usage/{id}` | Read scoped record  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AIFeedback

Implementation boundary: `services/api/app/Modules/Intelligence/AIFeedback`.
Owned table definitions: ai_feedback (SL-DB-198)

The registered controller serves existing local synthetic feedback through the shared examples service, including its one-feedback-per-result rule.

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-596   | `GET /api/v1/intelligence/ai-feedback`      | List scoped records              |
| SL-API-597   | `GET /api/v1/intelligence/ai-feedback/{id}` | Read scoped record               |
| SL-API-598   | `POST /api/v1/intelligence/ai-feedback`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## AIReview

Implementation boundary: `services/api/app/Modules/Intelligence/AIReview`.

`AiReviewController` serves the existing extraction review routes. The extraction service continues to enforce document access and the review requirements.
Owned table definitions: ai_reviews (SL-DB-199)

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-599   | `GET /api/v1/intelligence/ai-review`      | List scoped records              |
| SL-API-600   | `GET /api/v1/intelligence/ai-review/{id}` | Read scoped record               |
| SL-API-601   | `POST /api/v1/intelligence/ai-review`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
