"use client"

import { SupplyRecordPanel } from "./record-panel"
import type { SupplyAction } from "../types/records"

const ACTIONS: readonly SupplyAction[] = [
  { label: "Approve", verb: "approve", when: ["draft", "pending_approval"] },
  { label: "Send", verb: "send", when: ["approved"] },
  {
    label: "Cancel",
    verb: "cancel",
    confirm: "Cancel this purchase order?",
    tone: "destructive",
    when: ["draft", "pending_approval", "approved"],
  },
]

export function SupplyPurchaseOrderDetailView() {
  return (
    <SupplyRecordPanel
      resource="supply-chain/purchase-orders"
      singular="purchase order"
      statusField="status"
      titleField=""
      detailBase="/supply/purchase-orders"
      actions={ACTIONS}
    />
  )
}
