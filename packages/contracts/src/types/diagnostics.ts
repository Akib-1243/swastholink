import type { CareRecord } from "./care-delivery"
import type { ClinicalEntry, ClinicalEntryDetails } from "./clinical"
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

export interface DiagnosticOrderItem {
  readonly id: string
  readonly testId: string
  readonly testName: string
  readonly specimenType: string | null
}

export interface DiagnosticOrder extends CareRecord<
  "ordered" | "reported" | "cancelled"
> {
  readonly patientId: string
  /** The workspace that asked. */
  readonly workspaceId: string
  readonly professionalId: string
  /** The names of the items, or the text of an order without items. */
  readonly testName: string
  /** Empty for an order that is only a name. No laboratory can work on it here. */
  readonly items: readonly DiagnosticOrderItem[]
  readonly performingWorkspaceId: string | null
  readonly priority: "routine" | "urgent" | "stat"
  readonly clinicalReason: string | null
  readonly resultId: string | null
}

export type CreateDiagnosticOrderRequest = {
  readonly workspaceId: string
  readonly patientId: string
  readonly priority?: DiagnosticOrder["priority"]
  readonly clinicalReason?: string | null
} & (
  | {
      readonly items: readonly { readonly testId: string }[]
      /** The ordering workspace when empty. */
      readonly performingWorkspaceId?: string | null
      readonly testName?: never
    }
  | {
      readonly testName: string
      readonly items?: never
      readonly performingWorkspaceId?: never
    }
)

/** The test a piece of work belongs to. */
interface DiagnosticWorkLine {
  readonly orderId: string
  readonly orderItemId: string
  readonly testName: string
  readonly patientId: string
  /** The workspace that performs the test. */
  readonly workspaceId: string
}

export interface Specimen
  extends
    CareRecord<
      "expected" | "collected" | "received" | "rejected" | "discarded"
    >,
    DiagnosticWorkLine {
  /** Made by the server; written on the tube. */
  readonly accessionNumber: string
  readonly specimenType: string
  readonly collectedAt: string | null
  readonly collectedByProfessionalId: string | null
  readonly receivedAt: string | null
  /** Why it was rejected. */
  readonly reasonCode: string | null
}

export interface CreateSpecimenRequest {
  readonly orderItemId: string
  /** Needed only when the test does not name its sample. */
  readonly specimenType?: string | null
}

export interface LaboratoryWorkItem
  extends
    CareRecord<"queued" | "running" | "awaiting_review" | "done" | "cancelled">,
    DiagnosticWorkLine {
  readonly specimenId: string | null
  readonly bench: string | null
  readonly assignedProfessionalId: string | null
  readonly startedAt: string | null
  readonly finishedAt: string | null
}

export interface CreateLaboratoryWorkItemRequest {
  readonly orderItemId: string
  /** A sample of the same order. One tube may serve several tests. */
  readonly specimenId?: string | null
  readonly bench?: string | null
  readonly assignedProfessionalId?: string | null
}

export interface ImagingStudy
  extends
    CareRecord<"scheduled" | "available" | "reported" | "cancelled">,
    DiagnosticWorkLine {
  readonly studyUid: string
  /** DICOM code of the machine. */
  readonly modality:
    "CR" | "DX" | "CT" | "MR" | "US" | "MG" | "XA" | "RF" | "NM" | "PT" | "OT"
  readonly bodySite: string | null
  readonly performedAt: string | null
}

export interface CreateImagingStudyRequest {
  readonly orderItemId: string
  readonly modality: ImagingStudy["modality"]
  readonly bodySite?: string | null
  /** From the hospital's imaging system. The server makes one when empty. */
  readonly studyUid?: string | null
}

/** Never changed. Not shown to the patient. */
export interface DiagnosticProcessingEvent extends DiagnosticWorkLine {
  readonly id: string
  readonly step: string
  readonly outcome: "passed" | "failed" | "information"
  readonly note: string | null
  readonly occurredAt: string
  readonly recordedByProfessionalId: string | null
  readonly createdAt: string
}

export interface CreateDiagnosticProcessingEventRequest {
  readonly orderItemId: string
  readonly step: string
  readonly outcome: DiagnosticProcessingEvent["outcome"]
  readonly note?: string | null
  readonly occurredAt?: string
}

/** By someone who did not write the report. Not shown to the patient. */
export interface DiagnosticQualityReview {
  readonly id: string
  readonly reportId: string
  readonly patientId: string
  readonly workspaceId: string
  readonly outcome: "approved" | "returned"
  readonly comment: string | null
  readonly reviewerProfessionalId: string | null
  readonly reviewedAt: string
}

export interface CreateDiagnosticQualityReviewRequest {
  readonly reportId: string
  readonly outcome: DiagnosticQualityReview["outcome"]
  readonly comment?: string | null
}

/** A final report. Preliminary ones are only in the diagnostic results. */
type FinalReportContent = DiagnosticResultContent & {
  readonly reportStatus: "final"
  /** Empty when the report answers no order. */
  readonly orderId: string | null
}

export type DiagnosticReport = ClinicalEntry<FinalReportContent>

export type DiagnosticReportDetails = ClinicalEntryDetails<FinalReportContent> &
  Pick<DiagnosticResultDetails, "results">

/** One step in the life of a specimen (gap G-18). Rows are never changed. */
export interface SpecimenEvent {
  readonly id: string
  readonly specimenId: string
  readonly eventType:
    "created" | "collected" | "received" | "rejected" | "discarded"
  readonly fromStatus: string | null
  readonly toStatus: string | null
  readonly note: string | null
  readonly actorId: string | null
  readonly sequence: number
  readonly occurredAt: string | null
}
