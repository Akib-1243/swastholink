"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/returns",
  title: "Returns",
  singular: "return",
  statusField: "status",
  statusOptions: ["requested", "accepted", "rejected", "completed"],
}

export function SupplyReturnsView() {
  return <SupplyBoard config={CONFIG} />
}
