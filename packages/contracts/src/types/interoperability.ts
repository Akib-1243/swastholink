export interface ExternalSystem {
  readonly id: string
  readonly workspaceId: string
  readonly name: string
  readonly systemKey: string
  readonly adapterType: "fhir_r4"
  /** The FHIR identifier system the other side must use for its patients. */
  readonly patientIdentifierSystem: string
  readonly status: "active" | "disabled"
  readonly patientMappings: readonly {
    /** The system's own number, or "uhid:" and the national health ID. */
    readonly externalPatientKey: string
    readonly patientId: string
    readonly status: "verified" | "revoked"
  }[]
  readonly version: number
}

export interface SystemConnection {
  readonly id: string
  readonly workspaceId: string
  readonly externalSystem: { readonly id: string; readonly name: string | null }
  readonly allowedDirection: "inbound"
  readonly status: "pending" | "active" | "revoked"
  readonly activatedAt: string | null
  readonly revokedAt: string | null
}

/** The credential is returned once, for the other system, and cannot be read again. */
export interface ActivatedSystemConnection extends SystemConnection {
  readonly credential: string
}

export type ExchangeStatus = "received" | "completed" | "rejected" | "failed"

export type ExchangeErrorCode =
  | "invalid_bundle"
  | "unsupported_resource"
  | "unsupported_field"
  | "unsupported_status"
  | "unsupported_code"
  | "duplicate_entry"
  | "invalid_reference"
  | "invalid_time"
  | "invalid_value"
  | "patient_identifier"
  | "patient_not_mapped"
  | "patient_mismatch"
  | "consent_missing"
  | "version_conflict"
  | "resource_changed"
  | "internal_error"

export interface Exchange {
  readonly id: string
  readonly connectionId: string
  readonly externalSystem: {
    readonly id: string | null
    readonly name: string | null
  }
  readonly direction: "inbound"
  readonly status: ExchangeStatus
  readonly errorCode: ExchangeErrorCode | null
  readonly attempts: number
  readonly retryable: boolean
  readonly correlationId: string
  readonly receivedAt: string
  readonly completedAt: string | null
}

export interface ExchangeDetails extends Exchange {
  readonly transformations: readonly TransformationOutcome[]
}

/** What became of one resource in one attempt. */
export interface TransformationOutcome {
  readonly id: string
  readonly exchangeId: string
  readonly attempt: number
  readonly resourceType: string
  readonly externalId: string | null
  /** "skipped" was read, but has no record of its own: a visit, hospital, doctor or panel. */
  readonly status: "matched" | "created" | "duplicate" | "skipped" | "rejected"
  readonly errorCode: ExchangeErrorCode | null
  readonly mappingVersion: string
  /** Opening the record still needs the patient's consent. */
  readonly recordId: string | null
}

export interface SynchronizationRun {
  readonly id: string
  readonly connectionId: string
  readonly status: "running" | "completed" | "failed"
  readonly exchangeCount: number
  readonly importedCount: number
  readonly cursorBefore: string | null
  readonly cursorAfter: string | null
  readonly startedAt: string
  readonly finishedAt: string | null
}
