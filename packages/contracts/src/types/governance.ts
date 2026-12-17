/** Where a governance policy stands. */
export const governancePolicyStatuses = [
  "draft",
  "approved",
  "retired",
] as const

export type GovernancePolicyStatus = (typeof governancePolicyStatuses)[number]

/** A policy that governs the work of a workspace, or of the whole platform. */
export interface GovernancePolicy {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly policyKey: string
  readonly release: string
  readonly title: string
  readonly documentId: string | null
  readonly effectiveFrom: string | null
  readonly reviewOn: string | null
  readonly status: GovernancePolicyStatus
  readonly createdAt: string | null
}

/** Where a quality event stands. */
export const qualityEventStatuses = ["open", "in_review", "closed"] as const

export type QualityEventStatus = (typeof qualityEventStatuses)[number]

/** Something that happened in a workspace and may need work done about it. */
export interface QualityEvent {
  readonly id: string
  readonly version: number
  readonly workspaceId: string
  readonly category: string
  readonly title: string
  readonly details: string | null
  readonly occurredAt: string | null
  readonly status: QualityEventStatus
  readonly createdAt: string | null
}

/** Where a corrective action stands. */
export const correctiveActionStatuses = [
  "open",
  "done",
  "verified",
  "cancelled",
] as const

export type CorrectiveActionStatus = (typeof correctiveActionStatuses)[number]

/** The work that answers a quality event, a risk or an incident. */
export interface CorrectiveAction {
  readonly id: string
  readonly version: number
  readonly qualityEventId: string | null
  readonly incidentId: string | null
  readonly riskId: string | null
  readonly title: string
  readonly ownerId: number
  readonly dueOn: string | null
  readonly completedAt: string | null
  readonly verifiedBy: number | null
  readonly status: CorrectiveActionStatus
  readonly createdAt: string | null
}

/** Where a risk stands. */
export const riskRegisterStatuses = [
  "open",
  "accepted",
  "reduced",
  "closed",
] as const

export type RiskRegisterStatus = (typeof riskRegisterStatuses)[number]

/** A risk that a workspace has registered. */
export interface RiskRegister {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly title: string
  readonly description: string
  readonly likelihood: number
  readonly impact: number
  readonly ownerId: number
  readonly treatment: string | null
  readonly reviewOn: string | null
  readonly status: RiskRegisterStatus
  readonly createdAt: string | null
}

/** Where an incident stands. */
export const incidentStatuses = ["open", "contained", "closed"] as const

export type IncidentStatus = (typeof incidentStatuses)[number]

/** Something that went wrong, and what was done about it. */
export interface Incident {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly incidentNumber: string
  readonly category: string
  readonly severity: string
  readonly title: string
  readonly details: string
  readonly occurredAt: string | null
  readonly detectedAt: string | null
  readonly authorityNotifiedAt: string | null
  readonly peopleNotifiedAt: string | null
  readonly closedAt: string | null
  readonly status: IncidentStatus
  readonly createdAt: string | null
}

/** Where a complaint stands. */
export const complaintStatuses = [
  "received",
  "in_review",
  "answered",
  "closed",
] as const

export type ComplaintStatus = (typeof complaintStatuses)[number]

/** A complaint made by a patient or a member of the public. */
export interface Complaint {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly complaintNumber: string
  readonly category: string
  readonly body: string
  readonly patientId: string | null
  readonly assignedTo: number | null
  readonly answeredAt: string | null
  readonly status: ComplaintStatus
  readonly createdAt: string | null
}

/** Where a dispute stands. */
export const disputeStatuses = [
  "open",
  "in_review",
  "resolved",
  "rejected",
] as const

export type DisputeStatus = (typeof disputeStatuses)[number]

/** A disagreement about a complaint, an invoice or a payment. */
export interface Dispute {
  readonly id: string
  readonly version: number
  readonly workspaceId: string
  readonly complaintId: string | null
  readonly invoiceId: string | null
  readonly paymentId: string | null
  readonly details: string
  readonly resolution: string | null
  readonly decidedBy: number | null
  readonly decidedAt: string | null
  readonly status: DisputeStatus
  readonly createdAt: string | null
}
