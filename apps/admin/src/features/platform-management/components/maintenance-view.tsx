"use client"

import { PlatformManagementBoard } from "./platform-management-board"
import type { PlatformManagementBoardConfig } from "../types/platform-management-records"

const CONFIG: PlatformManagementBoardConfig = {
  resource: "platform/configuration",
  title: "Maintenance",
  singular: "maintenance window",
  statusField: "status",
  query: {"category": "maintenance"},
}

/** Maintenance: a register read from the admin API. */
export function PlatformMaintenanceView() {
  return <PlatformManagementBoard config={CONFIG} />
}
