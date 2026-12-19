import type { ClinicalEntry } from "@swastholink/contracts"

export const PRESCRIPTIONS_PER_PAGE = 20

/** A prescription as the backend presents it: the content plus its record. */
export type Prescription = ClinicalEntry<{
  readonly encounterId: string | null
  readonly medication: string
  readonly instructions: string
  readonly cancelled: boolean
}>
