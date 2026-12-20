"use client"

import { FacilityRecordPanel } from "./record-panel"
import type { FacilityAction } from "../types/records"

const ACTIONS: readonly FacilityAction[] = [
  {
    label: "Cancel",
    verb: "cancel",
    confirm: "Cancel this admission?",
    tone: "destructive",
    when: ["pending", "requested"],
  },
]

export function AdmissionDetailView() {
  return (
    <FacilityRecordPanel
      resource="healthcare-operations/admission-management"
      singular="admission"
      statusField="status"
      titleField=""
      detailBase="/admissions"
      actions={ACTIONS}
    />
  )
}
