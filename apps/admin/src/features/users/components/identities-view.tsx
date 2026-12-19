"use client"

import { UsersBoard } from "./users-board"
import type { UsersBoardConfig } from "../types/users-records"

const CONFIG: UsersBoardConfig = {
  resource: "identity/accounts",
  title: "Identities",
  singular: "account",
  statusField: "status",
  statusOptions: ["active", "suspended", "closed", "pending"],
}

/** Identities: a register read from the admin API. */
export function UsersIdentitiesView() {
  return <UsersBoard config={CONFIG} />
}
