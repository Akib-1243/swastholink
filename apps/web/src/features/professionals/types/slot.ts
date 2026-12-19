/** A bookable time of one professional, as the public discovery API sends it. */
export interface Slot {
  readonly id: string
  readonly professionalId: string
  /** ISO instant, UTC. */
  readonly startsAt: string
  readonly endsAt: string
  /** Places still open in this time. */
  readonly available: number
  readonly visitMode?: string
  readonly feeMinor?: number
  readonly currency?: string
  readonly facilityId?: string | null
}

export interface SlotPage {
  readonly data: readonly Slot[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}
