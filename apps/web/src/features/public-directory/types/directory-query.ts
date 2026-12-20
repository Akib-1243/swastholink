/** Filters of a directory list after the address has been checked. */
export interface DirectoryQuery {
  readonly q?: string
  readonly sort: "name" | "-name" | "soonest" | "nearest"
  readonly page: number
  /** Cards in a grid, or one wider row per result. */
  readonly view: "grid" | "list"
  readonly profession?: string
  readonly organizationType?: string
  readonly specialty?: string
  readonly district?: string
  /** Professionals with a free time today or this week. */
  readonly available?: "today" | "week"
  readonly visitMode?: "in_person" | "video" | "home"
  readonly gender?: "female" | "male"
  /** Highest fee in whole taka. */
  readonly feeMax?: string
  /** "1" when only places with emergency care are wanted. */
  readonly emergency?: "1"
  readonly openNow?: "1"
  readonly kind?: "blood" | "urine" | "stool" | "saliva" | "imaging"
  readonly homeCollection?: "1"
  readonly delivery?: "in_person" | "video" | "home"
  readonly age?: string
  /** The visitor's position, sent only after they tap "Near me". */
  readonly lat?: string
  readonly lng?: string
}

export type DirectoryFilterName =
  | "profession"
  | "organizationType"
  | "specialty"
  | "district"
  | "available"
  | "visitMode"
  | "gender"
  | "feeMax"
  | "emergency"
  | "openNow"
  | "kind"
  | "homeCollection"
  | "delivery"
  | "age"

/** An extra filter a category adds to the filter panel. */
export type DirectoryFilterField =
  | {
      readonly kind: "select"
      readonly name: DirectoryFilterName
      readonly label: string
      readonly anyLabel: string
      readonly options: readonly {
        readonly value: string
        readonly label: string
      }[]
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

export type SearchParams = Readonly<
  Record<string, string | string[] | undefined>
>
