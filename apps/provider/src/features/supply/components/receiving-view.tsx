"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/receiving",
  title: "Receiving",
  singular: "receipt",
  statusField: "status",
  statusOptions: ["pending", "received", "cancelled"],
  actions: [
    {
      label: "Accept",
      verb: "accept",
      confirm:
        "Accept this delivery? Accepted goods enter stock as a movement.",
    },
    {
      label: "Reject",
      verb: "reject",
      tone: "destructive",
      confirm:
        "Reject this delivery? The goods are refused and the reason stays on the record.",
    },
  ],
}

export function SupplyReceivingView() {
  return <SupplyBoard config={CONFIG} />
}
