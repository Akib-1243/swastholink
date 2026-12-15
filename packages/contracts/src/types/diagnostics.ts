import type { ClinicalEntryDetails } from "./clinical"
import type { ObservationRecord } from "./personal-health"

export interface DiagnosticResultContent {
  readonly title: string
  readonly conclusion: string | null
  readonly reportStatus: "preliminary" | "final"
  readonly issuedAt: string | null
  /** Recorded first, for the same patient and workspace. */
  readonly observationIds: readonly string[]
}

export type DiagnosticResultDetails =
  ClinicalEntryDetails<DiagnosticResultContent> & {
    /** The values the reader may open. Can be fewer than `observationIds`. */
    readonly results: readonly ObservationRecord[]
  }
