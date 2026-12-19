"use client"

import { UsersBoard } from "./users-board"
import type { UsersBoardConfig } from "../types/users-records"

const CONFIG: UsersBoardConfig = {
  resource: "verification-requests",
  title: "Verification requests",
  singular: "verification request",
  statusField: "status",
  statusOptions: ["submitted", "approved", "rejected", "withdrawn"],
}

/** Verification: a register read from the admin API. */
export function UsersVerificationView() {
  return <UsersBoard config={CONFIG} />
}
