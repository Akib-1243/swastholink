/** An open time of one professional, as the public slot list returns it. */
export interface ScheduleSlot {
  readonly id: string
  readonly professionalId: string
  readonly startsAt: string
  readonly endsAt: string
  /** Places still free in this time; 0 means it is taken. */
  readonly available: number
  readonly visitMode?: "in_person" | "video" | "home"
  readonly feeMinor?: number | null
  readonly currency?: string | null
}
