"use client"

import { MessagingRecordPanel } from "./record-panel"
import type { MessagingAction } from "../types/records"

const ACTIONS: readonly MessagingAction[] = []

export function MessageDetailView() {
  return (
    <MessagingRecordPanel
      resource="shared-services/messaging"
      singular="conversation"
      statusField="status"
      titleField="subject"
      detailBase="/messages"
      actions={ACTIONS}
    />
  )
}
