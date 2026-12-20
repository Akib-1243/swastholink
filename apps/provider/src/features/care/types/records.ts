import type { FormField } from "@/components/shared/entry-form"

export interface CareRow extends Record<string, unknown> {
  readonly id: string
}

export interface CarePage {
  readonly data: readonly CareRow[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}

/** One action offered on a record: the verb is appended to the record's URL. */
export interface CareAction {
  readonly label: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly confirm?: string
  readonly tone?: "destructive"
  readonly when?: readonly string[]
  readonly body?: Readonly<Record<string, unknown>>
  readonly versioned?: boolean
}

/** Everything a Care board needs to render one resource. */
export interface CareBoardConfig {
  readonly resource: string
  readonly title: string
  readonly singular: string
  readonly titleField?: string
  readonly statusField?: string
  readonly statusOptions?: readonly string[]
  readonly detailBase?: string
  readonly fields?: readonly FormField[]
  readonly actions?: readonly CareAction[]
  readonly createBody?: Readonly<Record<string, unknown>>
  readonly query?: Readonly<Record<string, string | number | undefined>>
  readonly empty?: string
  readonly searchable?: boolean
  readonly readOnly?: boolean
  readonly patientScoped?: boolean
}
