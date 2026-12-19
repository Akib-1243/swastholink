"use client"

import { SupportBoard } from "./support-board"
import type { SupportBoardConfig } from "../types/support-records"

const CONFIG: SupportBoardConfig = {
  resource: "care-delivery/care-escalations",
  title: "Escalations",
  singular: "escalation",
  statusField: "status",
  statusOptions: ["open", "acknowledged", "resolved", "closed"],
}

/** Escalations: a register read from the admin API. */
export function SupportEscalationsView() {
  return <SupportBoard config={CONFIG} />
}
