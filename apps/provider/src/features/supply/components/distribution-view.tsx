"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/distribution",
  title: "Distribution",
  singular: "distribution order",
  statusField: "status",
  statusOptions: ["pending", "approved", "dispatched", "delivered", "cancelled"],
}

export function SupplyDistributionView() {
  return <SupplyBoard config={CONFIG} />
}
