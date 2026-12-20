export interface ProfessionalVerificationRow extends Record<string, unknown> {
  readonly id: string
}

export interface ProfessionalVerificationPage {
  readonly data: readonly ProfessionalVerificationRow[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}

/** One action offered on a record: the verb is appended to the record's URL. */
export interface ProfessionalVerificationAction {
  readonly label: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly confirm?: string
  readonly tone?: "destructive"
  readonly when?: readonly string[]
  readonly versioned?: boolean
  readonly body?: Readonly<Record<string, unknown>>
}

/** Everything a professional verification register needs to render one resource. */
export interface ProfessionalVerificationBoardConfig {
  readonly resource: string
  readonly title: string
  readonly singular: string
  readonly titleField?: string
  readonly statusField?: string
  readonly statusOptions?: readonly string[]
  readonly query?: Readonly<Record<string, string | number | undefined>>
  readonly actions?: readonly ProfessionalVerificationAction[]
  readonly searchable?: boolean
}
