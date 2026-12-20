import type { FormField } from "@/components/shared/entry-form"

export interface PharmacyRow extends Record<string, unknown> {
  readonly id: string
}

export interface PharmacyPage {
  readonly data: readonly PharmacyRow[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}

/** One action offered on a record: the verb is appended to the record's URL. */
export interface PharmacyAction {
  readonly label: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly confirm?: string
  readonly tone?: "destructive"
  readonly when?: readonly string[]
  readonly body?: Readonly<Record<string, unknown>>
  readonly versioned?: boolean
}

/** Everything a Pharmacy board needs to render one resource. */
export interface PharmacyBoardConfig {
  readonly resource: string
  readonly title: string
  readonly singular: string
  readonly titleField?: string
  readonly statusField?: string
  readonly statusOptions?: readonly string[]
  readonly detailBase?: string
  readonly fields?: readonly FormField[]
  readonly actions?: readonly PharmacyAction[]
  readonly createBody?: Readonly<Record<string, unknown>>
  readonly query?: Readonly<Record<string, string | number | undefined>>
  readonly empty?: string
  readonly searchable?: boolean
  readonly readOnly?: boolean
  readonly patientScoped?: boolean
}
