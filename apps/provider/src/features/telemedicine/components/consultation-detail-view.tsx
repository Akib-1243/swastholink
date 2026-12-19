"use client"

import { TelemedicineRecordPanel } from "./record-panel"
import type { TelemedicineAction } from "../types/records"

const ACTIONS: readonly TelemedicineAction[] = []

export function TelemedicineDetailView() {
  return (
    <TelemedicineRecordPanel
      resource="care-delivery/telehealth"
      singular="telehealth consultation"
      statusField="status"
      titleField=""
      detailBase="/telemedicine"
      actions={ACTIONS}
    />
  )
}
