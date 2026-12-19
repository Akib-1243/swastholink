/** Fields every care record shares, plus what each kind adds. */
export interface CareRecordRow {
  readonly id: string
  readonly status?: string | null
  readonly version?: number
  readonly createdAt?: string | null
  readonly eventAt?: string | null
  readonly [field: string]: unknown
}

export type CareRecordKind =
  | "vitals"
  | "laboratory"
  | "imaging"
  | "medications"
  | "documents"
