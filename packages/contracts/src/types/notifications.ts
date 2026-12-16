export type NotificationCategory =
  "appointments" | "results" | "billing" | "care" | "security" | "news"

/** The text never names a person or a health detail. */
export interface Notification {
  readonly id: string
  readonly category: NotificationCategory
  readonly title: string
  readonly body: string
  /** What it is about, for example `consent`. Open it through its own API, which checks access. */
  readonly subjectType: string | null
  readonly subjectId: string | null
  /** Null until the user has read it. */
  readonly readAt: string | null
  readonly createdAt: string
}
