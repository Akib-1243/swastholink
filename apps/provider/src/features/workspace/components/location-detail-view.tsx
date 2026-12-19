"use client"

import { WorkspaceRecordPanel } from "./record-panel"
import type { WorkspaceAction } from "../types/records"

const ACTIONS: readonly WorkspaceAction[] = []

export function WorkspaceLocationDetailView() {
  return (
    <WorkspaceRecordPanel
      resource="platform/locations"
      singular="location"
      statusField="status"
      titleField=""
      detailBase="/workspace/locations"
      actions={ACTIONS}
    />
  )
}
