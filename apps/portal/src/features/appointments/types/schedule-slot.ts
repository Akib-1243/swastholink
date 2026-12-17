/** A bookable slot returned by the scheduling API. */
export interface ScheduleSlot {
  readonly id: string
  readonly version: number
  readonly startsAt: string
  readonly available: boolean
  readonly booked: boolean
}
