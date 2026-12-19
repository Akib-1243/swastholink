/** Where a conversation with the assistant stands. */
export const aiConversationStatuses = ["active", "archived"] as const

export type AiConversationStatus = (typeof aiConversationStatuses)[number]

/** A conversation a person is having with the assistant. */
export interface AiConversation {
  readonly id: string
  readonly version: number
  readonly title: string | null
  readonly patientId: string | null
  readonly workspaceId: string | null
  readonly status: AiConversationStatus
  readonly expiresAt: string | null
  readonly createdAt: string | null
}

/** Where an assisted task stands. */
export const aiTaskStatuses = [
  "proposed",
  "accepted",
  "rejected",
  "done",
] as const

export type AiTaskStatus = (typeof aiTaskStatuses)[number]

/** A task the assistant proposes for a person to do. */
export interface AiTask {
  readonly id: string
  readonly version: number
  readonly aiRequestId: string
  readonly workspaceId: string | null
  readonly assignedTo: string | null
  readonly title: string
  readonly status: AiTaskStatus
  readonly decidedBy: string | null
  readonly decidedAt: string | null
  readonly createdAt: string | null
}

/** Where an assisted workflow stands. */
export const aiWorkflowStatuses = ["draft", "approved", "retired"] as const

export type AiWorkflowStatus = (typeof aiWorkflowStatuses)[number]

/** A workflow the assistant may follow. */
export interface AiWorkflow {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly workflowKey: string
  readonly release: string
  readonly definition: Readonly<Record<string, unknown>>
  readonly status: AiWorkflowStatus
  readonly approvedBy: string | null
  readonly createdAt: string | null
  readonly updatedAt: string | null
}

/** Where a knowledge source stands. */
export const knowledgeSourceStatuses = ["draft", "approved", "retired"] as const

export type KnowledgeSourceStatus = (typeof knowledgeSourceStatuses)[number]

/** A document the assistant may rely on. */
export interface KnowledgeSource {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly documentId: string
  readonly title: string
  readonly release: string
  readonly status: KnowledgeSourceStatus
  readonly reviewedBy: string | null
  readonly reviewedAt: string | null
  readonly reviewDueOn: string | null
  readonly createdAt: string | null
  readonly updatedAt: string | null
}
