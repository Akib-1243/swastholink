/** Filters of a directory list after the address has been checked. */
export interface DirectoryQuery {
  readonly q?: string
  /** `soonest` is offered only where a list passes it in its sort options. */
  readonly sort: "name" | "-name" | "soonest"
  readonly page: number
  /** Cards in a grid, or one wider row per result. */
  readonly view: "grid" | "list"
  readonly profession?: string
  readonly organizationType?: string
  readonly specialty?: string
  readonly district?: string
  /** Professionals with a free time today or within seven days. */
  readonly available?: "today" | "week"
}

export type DirectoryFilterName =
  | "profession"
  | "organizationType"
  | "specialty"
  | "district"
  | "available"

/** An extra filter a category adds to the filter panel. */
export type DirectoryFilterField =
  | {
      readonly kind: "select"
      readonly name: DirectoryFilterName
      readonly label: string
      readonly anyLabel: string
      readonly options: readonly { readonly value: string; readonly label: string }[]
    }
  | {
      readonly kind: "text"
      readonly name: DirectoryFilterName
      readonly label: string
      readonly placeholder: string
    }

export interface DirectorySortOption {
  readonly value: DirectoryQuery["sort"]
  readonly label: string
}

export type SearchParams = Readonly<Record<string, string | string[] | undefined>>
