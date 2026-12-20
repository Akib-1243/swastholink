"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/purchase-orders",
  title: "Purchase orders",
  singular: "purchase order",
  statusField: "status",
  statusOptions: [
    "draft",
    "pending_approval",
    "approved",
    "sent",
    "received",
    "cancelled",
  ],
  detailBase: "/supply/purchase-orders",
  actions: [
    { label: "Approve", verb: "approve", when: ["draft", "pending_approval"] },
    { label: "Send", verb: "send", when: ["approved"] },
    {
      label: "Cancel",
      verb: "cancel",
      confirm: "Cancel this purchase order?",
      tone: "destructive",
      when: ["draft", "pending_approval", "approved"],
    },
  ],
}

export function SupplyPurchaseOrdersView() {
  return <SupplyBoard config={CONFIG} />
}
