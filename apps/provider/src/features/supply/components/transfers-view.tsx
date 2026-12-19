"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/stock-transfers",
  title: "Stock transfers",
  singular: "stock transfer",
  statusField: "status",
  statusOptions: ["requested", "approved", "in_transit", "completed", "cancelled"],
}

export function SupplyTransfersView() {
  return <SupplyBoard config={CONFIG} />
}
