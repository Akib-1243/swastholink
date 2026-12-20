export type PlanFeeVisitType = "follow_up" | "report_review"

export interface PlanFee {
  readonly id: string
  readonly visitType: PlanFeeVisitType
  readonly amountMinor: number
  readonly currency: string
  readonly followUpValidDays: number | null
  readonly effectiveFrom: string
  readonly effectiveUntil: string | null
}

/** What the plan controls need from a plan; the plan list sends more. */
export interface ControlledPlan {
  readonly id: string
  readonly version: number
  readonly status: string
  readonly currency: string | null
  readonly fees?: readonly PlanFee[]
  readonly rules: readonly {
    readonly id: string
    readonly weekday: number
    readonly startsAt: string
    readonly endsAt: string
    readonly validUntil: string | null
  }[]
}

export interface PlanSlot {
  readonly id: string
  readonly startsAt: string
  readonly endsAt: string
  readonly capacity: number
  readonly bookedCount: number
  readonly status: "open" | "blocked" | "full" | "cancelled" | string
  readonly version: number
}
