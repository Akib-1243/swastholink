"use client"

import { SupportBoard } from "./support-board"
import type { SupportBoardConfig } from "../types/support-records"

const CONFIG: SupportBoardConfig = {
  resource: "governance/disputes",
  title: "Disputes",
  singular: "dispute",
  statusField: "status",
  statusOptions: ["open", "in_progress", "resolved", "closed"],
}

/** Disputes: a register read from the admin API. */
export function SupportDisputesView() {
  return <SupportBoard config={CONFIG} />
}
