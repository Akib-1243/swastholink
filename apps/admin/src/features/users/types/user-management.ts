export type AccountStatusAction = "suspend" | "restore"

export interface RoleChange {
  readonly operation: "grant" | "revoke"
  readonly role: string
}
