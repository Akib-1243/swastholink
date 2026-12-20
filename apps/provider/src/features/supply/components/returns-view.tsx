"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/returns",
  title: "Returns",
  singular: "return",
  statusField: "status",
  statusOptions: ["requested", "accepted", "rejected", "completed"],
  actions: [
    {
      label: "Accept",
      verb: "accept",
      confirm: "Accept this return?",
    },
    {
      label: "Reject",
      verb: "reject",
      tone: "destructive",
      confirm: "Reject this return? The reason stays on the record.",
    },
    {
      label: "Complete",
      verb: "complete",
      confirm: "Complete this return? The stock movement is finalised.",
    },
  ],
}

export function SupplyReturnsView() {
  return <SupplyBoard config={CONFIG} />
}
