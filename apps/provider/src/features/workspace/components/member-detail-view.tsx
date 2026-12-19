"use client"

import { WorkspaceRecordPanel } from "./record-panel"
import type { WorkspaceAction } from "../types/records"

const ACTIONS: readonly WorkspaceAction[] = []

export function WorkspaceMemberDetailView() {
  return (
    <WorkspaceRecordPanel
      resource="memberships"
      singular="member"
      statusField="status"
      titleField=""
      detailBase="/workspace/members"
      actions={ACTIONS}
    />
  )
}
