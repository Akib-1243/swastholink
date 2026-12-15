import type {
  AccountAuditSummary,
  AccountSessionSummary,
} from "@swastholink/contracts"

export interface SessionSecurity {
  readonly sessions: readonly AccountSessionSummary[]
  readonly activity: readonly AccountAuditSummary[]
}

export interface SessionNotice {
  readonly tone: "success" | "error"
  readonly title: string
}
