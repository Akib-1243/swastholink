"use client"

import { DocumentsRecordPanel } from "./record-panel"
import type { DocumentsAction } from "../types/records"

const ACTIONS: readonly DocumentsAction[] = []

export function DocumentDetailView() {
  return (
    <DocumentsRecordPanel
      resource="documents"
      singular="document"
      statusField="status"
      titleField=""
      detailBase="/documents"
      actions={ACTIONS}
    />
  )
}
