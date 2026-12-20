export interface ContentManagementRow extends Record<string, unknown> {
  readonly id: string
}

export interface ContentManagementPage {
  readonly data: readonly ContentManagementRow[]
  readonly meta?: {
    readonly total: number
    readonly page: number
    readonly perPage: number
  }
}

/** One action offered on a record: the verb is appended to the record's URL. */
export interface ContentManagementAction {
  readonly label: string
  readonly verb: string
  readonly method?: "POST" | "PATCH" | "DELETE"
  readonly confirm?: string
  readonly tone?: "destructive"
  readonly when?: readonly string[]
  readonly versioned?: boolean
  readonly body?: Readonly<Record<string, unknown>>
}

/** Everything a content register needs to render one resource. */
export interface ContentManagementBoardConfig {
  readonly resource: string
  readonly title: string
  readonly singular: string
  readonly titleField?: string
  readonly statusField?: string
  readonly statusOptions?: readonly string[]
  readonly query?: Readonly<Record<string, string | number | undefined>>
  readonly actions?: readonly ContentManagementAction[]
  readonly searchable?: boolean
}
