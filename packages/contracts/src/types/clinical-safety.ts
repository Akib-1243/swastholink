/** Something in the care of a workspace that could harm a patient, and what is done against it. */
export interface ClinicalSafetyCase {
  readonly id: string
  readonly workspaceId: string
  readonly recordId: string | null
  readonly title: string
  readonly hazard: string
  readonly mitigation: string | null
  readonly status: "draft" | "in_review" | "approved" | "closed"
  readonly version: number
  /** The writer submits it and cannot approve it. */
  readonly writtenByMe: boolean
  readonly approvedAt: string | null
  readonly createdAt: string
}

export type CreateClinicalSafetyCaseRequest = Pick<
  ClinicalSafetyCase,
  "workspaceId" | "title" | "hazard"
> & { readonly mitigation?: string; readonly recordId?: string }
