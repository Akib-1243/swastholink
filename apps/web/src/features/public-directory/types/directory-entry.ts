export type DirectoryCategory =
  | "professionals"
  | "organizations"
  | "specialties"
  | "services"
  | "tests"
  | "packages"

export interface DirectoryEntry {
  readonly id: string
  readonly name: string
  readonly href: string
  readonly description?: string | null
  readonly facts?: readonly { readonly label: string; readonly value: string }[]
}
