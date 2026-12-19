"use client"

import { ResponseRecordPanel } from "./record-panel"
import type { ResponseAction } from "../types/records"

const ACTIONS: readonly ResponseAction[] = []

export function ResponseRequestDetailView() {
  return (
    <ResponseRecordPanel
      resource="medical-response/response-requests"
      singular="response request"
      statusField="status"
      titleField=""
      detailBase="/response/requests"
      actions={ACTIONS}
    />
  )
}
