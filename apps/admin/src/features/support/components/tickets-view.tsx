"use client"

import { SupportBoard } from "./support-board"
import type { SupportBoardConfig } from "../types/support-records"

const CONFIG: SupportBoardConfig = {
  resource: "shared-services/support",
  title: "Tickets",
  singular: "ticket",
  statusField: "status",
  statusOptions: ["open", "pending", "resolved", "closed"],
}

/** Tickets: a register read from the admin API. */
export function SupportTicketsView() {
  return <SupportBoard config={CONFIG} />
}
