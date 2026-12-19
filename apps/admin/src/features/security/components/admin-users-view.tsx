"use client"

import { SecurityBoard } from "./security-board"
import type { SecurityBoardConfig } from "../types/security-records"

const CONFIG: SecurityBoardConfig = {
  resource: "identity/accounts",
  title: "Admin users",
  singular: "admin account",
  statusField: "status",
  statusOptions: ["active", "suspended", "closed"],
  query: {"role": "admin"},
}

/** Admin Users: a register read from the admin API. */
export function SecurityAdminUsersView() {
  return <SecurityBoard config={CONFIG} />
}
