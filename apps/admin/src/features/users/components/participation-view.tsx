"use client"

import { UsersBoard } from "./users-board"
import type { UsersBoardConfig } from "../types/users-records"

const CONFIG: UsersBoardConfig = {
  resource: "identity/participations",
  title: "Participation",
  singular: "participation",
  statusField: "status",
  statusOptions: ["active", "pending", "verified", "inactive"],
}

/** Participation: a register read from the admin API. */
export function UsersParticipationView() {
  return <UsersBoard config={CONFIG} />
}
