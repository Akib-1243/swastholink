"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/stock-transfers",
  title: "Stock transfers",
  singular: "stock transfer",
  statusField: "status",
  statusOptions: [
    "requested",
    "approved",
    "in_transit",
    "completed",
    "cancelled",
  ],
  actions: [
    {
      label: "Send",
      verb: "send",
      confirm: "Send this transfer? Stock leaves the sending warehouse.",
    },
    {
      label: "Receive",
      verb: "receive",
      confirm: "Receive this transfer? Stock enters this warehouse.",
    },
    {
      label: "Cancel",
      verb: "cancel",
      tone: "destructive",
      confirm: "Cancel this transfer? It stays in the record as cancelled.",
    },
  ],
}

export function SupplyTransfersView() {
  return <SupplyBoard config={CONFIG} />
}
