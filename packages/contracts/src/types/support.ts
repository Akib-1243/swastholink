/** Where a support ticket stands. */
export const supportTicketStatuses = [
  "open",
  "in_progress",
  "resolved",
  "closed",
] as const

export type SupportTicketStatus = (typeof supportTicketStatuses)[number]

/** The kinds of help a patient can ask for. */
export const supportCategories = [
  "general",
  "billing",
  "technical",
  "clinical",
  "complaint",
] as const

export type SupportCategory = (typeof supportCategories)[number]

/** A request for help. */
export interface SupportTicket {
  readonly id: string
  readonly version: number
  readonly requesterId: string
  readonly workspaceId: string | null
  readonly category: SupportCategory
  readonly subject: string
  readonly body: string
  readonly status: SupportTicketStatus
  readonly priority: string
  readonly resolvedAt: string | null
  readonly createdAt: string | null
}

/** One message on a support ticket. */
export interface SupportMessage {
  readonly id: string
  readonly version: number
  readonly ticketId: string
  readonly authorUserId: string
  readonly body: string
  readonly sentAt: string | null
}

/** One ticket together with the messages on it. */
export interface SupportTicketDetails {
  readonly ticket: SupportTicket
  readonly messages: readonly SupportMessage[]
}
