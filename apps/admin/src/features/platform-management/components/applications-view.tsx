"use client"

import { PlatformManagementBoard } from "./platform-management-board"
import type { PlatformManagementBoardConfig } from "../types/platform-management-records"

const CONFIG: PlatformManagementBoardConfig = {
  resource: "workspaces",
  title: "Applications",
  singular: "workspace",
  statusField: "status",
  statusOptions: ["active", "suspended"],
}

/** Applications: a register read from the admin API. */
export function PlatformApplicationsView() {
  return <PlatformManagementBoard config={CONFIG} />
}
