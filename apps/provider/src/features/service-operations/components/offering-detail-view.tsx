"use client"

import { ServiceOpsRecordPanel } from "./record-panel"
import type { ServiceOpsAction } from "../types/records"

const ACTIONS: readonly ServiceOpsAction[] = []

export function OfferingDetailView() {
  return (
    <ServiceOpsRecordPanel
      resource="healthcare-access/offerings"
      singular="offering"
      statusField="status"
      titleField=""
      detailBase="/offerings"
      actions={ACTIONS}
    />
  )
}
