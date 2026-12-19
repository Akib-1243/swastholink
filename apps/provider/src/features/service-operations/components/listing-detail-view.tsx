"use client"

import { ServiceOpsRecordPanel } from "./record-panel"
import type { ServiceOpsAction } from "../types/records"

const ACTIONS: readonly ServiceOpsAction[] = []

export function ListingDetailView() {
  return (
    <ServiceOpsRecordPanel
      resource="healthcare-access/listings"
      singular="listing"
      statusField="status"
      titleField=""
      detailBase="/listings"
      actions={ACTIONS}
    />
  )
}
