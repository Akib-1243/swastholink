/** Where an outpatient visit stands. */
export const outpatientVisitStatuses = [
  "waiting",
  "in_progress",
  "completed",
  "cancelled",
] as const

export type OutpatientVisitStatus = (typeof outpatientVisitStatuses)[number]

/** A visit a patient makes to an outpatient department. */
export interface OutpatientVisit {
  readonly id: string
  readonly version: number
  readonly encounterId: string
  readonly departmentId: string | null
  readonly queueTicketId: string | null
  readonly disposition: string | null
  readonly status: OutpatientVisitStatus
  readonly createdAt: string | null
}

/** Where an inpatient stay stands. */
export const inpatientStayStatuses = [
  "admitted",
  "discharged",
  "cancelled",
] as const

export type InpatientStayStatus = (typeof inpatientStayStatuses)[number]

/** A stay a patient has in a hospital. */
export interface InpatientStay {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string | null
  readonly facilityId: string | null
  readonly admissionNumber: string | null
  readonly encounterId: string | null
  readonly attendingProfessionalId: string | null
  readonly admittedAt: string | null
  readonly expectedDischargeOn: string | null
  readonly dischargedAt: string | null
  readonly dischargeType: string | null
  readonly status: InpatientStayStatus
  readonly createdAt: string | null
}

/** Where an admission request stands. */
export const admissionRequestStatuses = [
  "requested",
  "approved",
  "declined",
  "admitted",
  "cancelled",
] as const

export type AdmissionRequestStatus = (typeof admissionRequestStatuses)[number]

/** A request to admit a patient to a hospital. */
export interface AdmissionRequest {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string | null
  readonly requestedBy: string
  readonly wardType: string | null
  readonly priority: string | null
  readonly reason: string | null
  readonly wantedOn: string | null
  readonly stayId: string | null
  readonly decidedBy: string | null
  readonly status: AdmissionRequestStatus
  readonly createdAt: string | null
}

/** Where a discharge summary stands. */
export const dischargeSummaryStatuses = ["draft", "approved"] as const

export type DischargeSummaryStatus = (typeof dischargeSummaryStatuses)[number]

/** The summary written before a patient leaves the hospital. */
export interface DischargeSummary {
  readonly id: string
  readonly version: number
  readonly recordId: string
  readonly stayId: string | null
  readonly summary: string
  readonly followUpText: string | null
  readonly approvedBy: string | null
  readonly approvedAt: string | null
  readonly status: DischargeSummaryStatus
  readonly createdAt: string | null
}

/** Where a patient transfer stands. */
export const patientTransferStatuses = [
  "requested",
  "accepted",
  "completed",
  "declined",
  "cancelled",
] as const

export type PatientTransferStatus = (typeof patientTransferStatuses)[number]

/** The move of a patient from one ward to another. */
export interface PatientTransfer {
  readonly id: string
  readonly version: number
  readonly stayId: string
  readonly fromWardId: string | null
  readonly toWardId: string | null
  readonly toBedId: string | null
  readonly requestedBy: string
  readonly acceptedBy: string | null
  readonly transferredAt: string | null
  readonly reason: string | null
  readonly status: PatientTransferStatus
  readonly createdAt: string | null
}

/** Where a queue ticket stands. */
export const queueTicketStatuses = [
  "waiting",
  "called",
  "in_service",
  "done",
  "skipped",
  "cancelled",
] as const

export type QueueTicketStatus = (typeof queueTicketStatuses)[number]

/** A place in the queue a patient waits in. */
export interface QueueTicket {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly departmentId: string | null
  readonly patientId: string
  readonly appointmentId: string | null
  readonly checkInPointId: string | null
  readonly serviceDate: string | null
  readonly ticketNumber: number | null
  readonly priority: string | null
  readonly status: QueueTicketStatus
  readonly checkedInAt: string | null
  readonly calledAt: string | null
  readonly finishedAt: string | null
  readonly createdAt: string | null
}

/** Where a bed stands. */
export const bedStatuses = [
  "available",
  "cleaning",
  "maintenance",
  "closed",
] as const

export type BedStatus = (typeof bedStatuses)[number]

/** A bed a patient lies in. */
export interface Bed {
  readonly id: string
  readonly version: number
  readonly wardId: string
  readonly code: string
  readonly status: BedStatus
  readonly createdAt: string | null
}

/** Where a ward stands. */
export const wardStatuses = ["active", "closed"] as const

export type WardStatus = (typeof wardStatuses)[number]

/** A ward patients may be admitted to. */
export interface Ward {
  readonly id: string
  readonly version: number
  readonly facilityId: string | null
  readonly departmentId: string | null
  readonly code: string
  readonly name: string
  readonly wardType: string | null
  readonly genderRule: string | null
  readonly status: WardStatus
  readonly createdAt: string | null
}

/** The note a nurse writes about a patient during a shift. */
export interface NursingNote {
  readonly id: string
  readonly version: number
  readonly recordId: string
  readonly stayId: string | null
  readonly nurseId: string | null
  readonly shift: string | null
  readonly body: string
  readonly amendsNoteId: string | null
  readonly createdAt: string | null
}

/** Where an emergency visit stands. */
export const emergencyVisitStatuses = [
  "waiting",
  "in_treatment",
  "completed",
] as const

export type EmergencyVisitStatus = (typeof emergencyVisitStatuses)[number]

/** An arrival at the emergency department. */
export interface EmergencyVisit {
  readonly id: string
  readonly version: number
  readonly encounterId: string
  readonly departmentId: string | null
  readonly arrivalMode: string | null
  readonly triageScale: string | null
  readonly triageLevel: string | null
  readonly triagedBy: string | null
  readonly triagedAt: string | null
  readonly disposition: string | null
  readonly status: EmergencyVisitStatus
  readonly createdAt: string | null
}

/** Where a critical care stay stands. */
export const criticalCareStayStatuses = ["active", "ended"] as const

export type CriticalCareStayStatus = (typeof criticalCareStayStatuses)[number]

/** The time a patient spends in critical care. */
export interface CriticalCareStay {
  readonly id: string
  readonly version: number
  readonly stayId: string
  readonly wardId: string | null
  readonly startedAt: string | null
  readonly endedAt: string | null
  readonly ventilated: boolean | null
  readonly status: CriticalCareStayStatus
  readonly createdAt: string | null
}

/** Where an operating room stands. */
export const operatingRoomStatuses = [
  "active",
  "maintenance",
  "closed",
] as const

export type OperatingRoomStatus = (typeof operatingRoomStatuses)[number]

/** A room an operation is performed in. */
export interface OperatingRoom {
  readonly id: string
  readonly version: number
  readonly facilityId: string | null
  readonly code: string
  readonly name: string
  readonly status: OperatingRoomStatus
  readonly createdAt: string | null
}

/** Where an operation booking stands. */
export const operationBookingStatuses = [
  "requested",
  "confirmed",
  "in_progress",
  "completed",
  "cancelled",
] as const

export type OperationBookingStatus = (typeof operationBookingStatuses)[number]

/** A booking made for an operation. */
export interface OperationBooking {
  readonly id: string
  readonly version: number
  readonly roomId: string
  readonly patientId: string
  readonly stayId: string | null
  readonly encounterId: string | null
  readonly leadProfessionalId: string | null
  readonly procedureDisplay: string | null
  readonly startsAt: string | null
  readonly endsAt: string | null
  readonly actualStartedAt: string | null
  readonly actualEndedAt: string | null
  readonly consentDocumentId: string | null
  readonly status: OperationBookingStatus
  readonly createdAt: string | null
}

/** Where a unit of blood stands. */
export const bloodUnitStatuses = [
  "quarantine",
  "available",
  "reserved",
  "issued",
  "transfused",
  "discarded",
  "expired",
] as const

export type BloodUnitStatus = (typeof bloodUnitStatuses)[number]

/** A unit of blood in the bank. */
export interface BloodUnit {
  readonly id: string
  readonly version: number
  readonly workspaceId: string | null
  readonly unitCode: string
  readonly component: string | null
  readonly bloodGroup: string | null
  readonly rh: string | null
  readonly collectedAt: string | null
  readonly expiresAt: string | null
  readonly screeningStatus: string | null
  readonly status: BloodUnitStatus
  readonly createdAt: string | null
}

/** Where a blood request stands. */
export const bloodRequestStatuses = [
  "requested",
  "matched",
  "issued",
  "completed",
  "cancelled",
] as const

export type BloodRequestStatus = (typeof bloodRequestStatuses)[number]

/** A request for units of blood. */
export interface BloodRequest {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly workspaceId: string | null
  readonly encounterId: string | null
  readonly stayId: string | null
  readonly requestedBy: string | null
  readonly component: string | null
  readonly bloodGroup: string | null
  readonly rh: string | null
  readonly unitsNeeded: number | null
  readonly neededAt: string | null
  readonly urgency: string | null
  readonly status: BloodRequestStatus
  readonly createdAt: string | null
}

/** Where a crossmatch stands. */
export const bloodCrossmatchStatuses = [
  "tested",
  "reserved",
  "issued",
  "transfused",
  "returned",
] as const

export type BloodCrossmatchStatus = (typeof bloodCrossmatchStatuses)[number]

/** The test of one blood unit against one patient's request. */
export interface BloodCrossmatch {
  readonly id: string
  readonly version: number
  readonly requestId: string
  readonly unitId: string
  readonly testedBy: string
  readonly result: string | null
  readonly testedAt: string | null
  readonly reservedUntil: string | null
  readonly issuedAt: string | null
  readonly issuedBy: string | null
  readonly emergencyReleaseReason: string | null
  readonly status: BloodCrossmatchStatus
  readonly createdAt: string | null
}
