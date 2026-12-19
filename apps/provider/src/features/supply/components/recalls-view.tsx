"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/recalls",
  title: "Recalls",
  singular: "recall",
  statusField: "status",
  statusOptions: ["open", "in_progress", "completed"],
}

export function SupplyRecallsView() {
  return <SupplyBoard config={CONFIG} />
}
