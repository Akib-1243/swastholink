export type SupportCategory =
  "account" | "technical" | "billing" | "privacy" | "other"
export type TicketPriority = "low" | "normal" | "high" | "urgent"
export type TicketStatus =
  "open" | "waiting" | "escalated" | "resolved" | "closed"

/** The page must ask users not to write health information. */
export interface SupportTicket {
  readonly id: string
  readonly ticketNumber: string
  readonly workspaceId: string | null
  readonly category: SupportCategory
  readonly subject: string
  readonly priority: TicketPriority
  /** `waiting` is for the answer of the requester. */
  readonly status: TicketStatus
  readonly version: number
  readonly requester: { readonly name: string; readonly email: string }
  readonly escalatedAt: string | null
  readonly resolvedAt: string | null
  readonly createdAt: string
}

export interface SupportMessage {
  readonly id: string
  readonly body: string
  readonly fromStaff: boolean
  /** Only support staff receive these. */
  readonly internal: boolean
  readonly sentAt: string
}

export interface SupportTicketDetail extends SupportTicket {
  /** The newest 100, the oldest of them first. */
  readonly messages: readonly SupportMessage[]
}

export interface CreateSupportTicketRequest {
  readonly category: SupportCategory
  readonly subject: string
  readonly body: string
  readonly workspaceId?: string
  readonly priority?: TicketPriority
}

export interface CreateSupportMessageRequest {
  readonly body: string
  /** Support staff only. */
  readonly internal?: boolean
}

export type ContactTopic = "general" | "partner" | "press" | "career" | "other"

export interface ContactMessage {
  readonly id: string
  readonly name: string
  readonly email: string
  readonly topic: ContactTopic
  readonly body: string
  readonly status: "new" | "handled" | "spam"
  readonly version: number
  readonly createdAt: string
}

export type SendContactMessageRequest = Pick<
  ContactMessage,
  "name" | "email" | "topic" | "body"
>

export interface HandleContactMessageRequest {
  readonly status: "handled" | "spam"
  readonly version: number
}

/** Where a support ticket stands. */
export const supportTicketStatuses = [
  "open",
  "waiting",
  "escalated",
  "resolved",
  "closed",
] as const

export type SupportTicketStatus = (typeof supportTicketStatuses)[number]

/** The kinds of help a patient can ask for. */
export const supportCategories = [
  "account",
  "billing",
  "technical",
  "privacy",
  "other",
] as const

/** One ticket together with the messages on it. */
export interface SupportTicketDetails {
  readonly ticket: SupportTicket
  readonly messages: readonly SupportMessage[]
}
