/** Filters of a directory list after the address has been checked. */
export interface DirectoryQuery {
  readonly q?: string
  readonly sort: "name" | "-name"
  readonly page: number
  /** Cards in a grid, or one wider row per result. */
  readonly view: "grid" | "list"
  readonly profession?: string
  readonly organizationType?: string
  readonly specialty?: string
  readonly district?: string
}

export type DirectoryFilterName =
  | "profession"
  | "organizationType"
  | "specialty"
  | "district"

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
