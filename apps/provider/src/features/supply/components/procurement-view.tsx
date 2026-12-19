"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/procurement",
  title: "Procurement",
  singular: "procurement case",
  statusField: "status",
  statusOptions: ["open", "in_progress", "completed", "cancelled"],
  actions: [{ label: "Complete", verb: "complete", when: ["in_progress"] }],
}

export function SupplyProcurementView() {
  return <SupplyBoard config={CONFIG} />
}
