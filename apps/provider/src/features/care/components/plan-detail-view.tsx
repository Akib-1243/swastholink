"use client"

import { CareRecordPanel } from "./record-panel"
import type { CareAction } from "../types/records"

const ACTIONS: readonly CareAction[] = []

export function CarePlanDetailView() {
  return (
    <CareRecordPanel
      resource="clinical/care-plans"
      singular="care plan"
      statusField="status"
      titleField=""
      detailBase="/care/plans"
      actions={ACTIONS}
    />
  )
}
