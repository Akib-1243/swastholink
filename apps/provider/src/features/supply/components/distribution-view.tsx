"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/distribution",
  title: "Distribution",
  singular: "distribution order",
  statusField: "status",
  statusOptions: [
    "pending",
    "approved",
    "dispatched",
    "delivered",
    "cancelled",
  ],
  actions: [
    {
      label: "Approve",
      verb: "approve",
      confirm: "Approve this distribution order?",
    },
    {
      label: "Dispatch",
      verb: "dispatch",
      confirm: "Dispatch this order? Stock leaves the warehouse on dispatch.",
    },
    {
      label: "Mark delivered",
      verb: "deliver",
      confirm: "Record that this order was delivered?",
    },
    {
      label: "Cancel",
      verb: "cancel",
      tone: "destructive",
      confirm:
        "Cancel this distribution order? It stays in the record as cancelled.",
    },
  ],
}

export function SupplyDistributionView() {
  return <SupplyBoard config={CONFIG} />
}
