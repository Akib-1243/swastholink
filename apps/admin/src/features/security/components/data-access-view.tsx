"use client"

import { SecurityBoard } from "./security-board"
import type { SecurityBoardConfig } from "../types/security-records"

const CONFIG: SecurityBoardConfig = {
  resource: "privacy/access-grants",
  title: "Data access",
  singular: "access grant",
  statusField: "status",
  statusOptions: ["active", "revoked", "expired"],
}

/** Data Access: a register read from the admin API. */
export function SecurityDataAccessView() {
  return <SecurityBoard config={CONFIG} />
}
