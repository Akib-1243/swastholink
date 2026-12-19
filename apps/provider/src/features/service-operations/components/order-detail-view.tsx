"use client"

import { ServiceOpsRecordPanel } from "./record-panel"
import type { ServiceOpsAction } from "../types/records"

const ACTIONS: readonly ServiceOpsAction[] = []

export function OrderDetailView() {
  return (
    <ServiceOpsRecordPanel
      resource="healthcare-access/orders"
      singular="order"
      statusField="status"
      titleField=""
      detailBase="/orders"
      actions={ACTIONS}
    />
  )
}
