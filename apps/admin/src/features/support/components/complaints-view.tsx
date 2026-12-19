"use client"

import { SupportBoard } from "./support-board"
import type { SupportBoardConfig } from "../types/support-records"

const CONFIG: SupportBoardConfig = {
  resource: "governance/complaints",
  title: "Complaints",
  singular: "complaint",
  statusField: "status",
  statusOptions: ["open", "investigating", "resolved", "closed"],
}

/** Complaints: a register read from the admin API. */
export function SupportComplaintsView() {
  return <SupportBoard config={CONFIG} />
}
