"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/receiving",
  title: "Receiving",
  singular: "receipt",
  statusField: "status",
  statusOptions: ["pending", "received", "cancelled"],
}

export function SupplyReceivingView() {
  return <SupplyBoard config={CONFIG} />
}
