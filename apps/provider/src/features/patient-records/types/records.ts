import type { FormField } from "@/components/shared/entry-form"

export interface PatientRecordsRow extends Record<string, unknown> {
  readonly id: string
}

export interface PatientRecordsPage {
  readonly data: readonly PatientRecordsRow[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}

/** One action offered on a record: the verb is appended to the record's URL. */
export interface PatientRecordsAction {
  readonly label: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly confirm?: string
  readonly tone?: "destructive"
  readonly when?: readonly string[]
  readonly body?: Readonly<Record<string, unknown>>
  readonly versioned?: boolean
}

/** Everything a Documents board needs to render one resource. */
export interface PatientRecordsBoardConfig {
  readonly resource: string
  readonly title: string
  readonly singular: string
  readonly titleField?: string
  readonly statusField?: string
  readonly statusOptions?: readonly string[]
  readonly detailBase?: string
  readonly fields?: readonly FormField[]
  readonly actions?: readonly PatientRecordsAction[]
  readonly createBody?: Readonly<Record<string, unknown>>
  readonly query?: Readonly<Record<string, string | number | undefined>>
  readonly empty?: string
  readonly searchable?: boolean
  readonly readOnly?: boolean
  readonly patientScoped?: boolean
}
