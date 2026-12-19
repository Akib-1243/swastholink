"use client"

import { PlatformManagementBoard } from "./platform-management-board"
import type { PlatformManagementBoardConfig } from "../types/platform-management-records"

const CONFIG: PlatformManagementBoardConfig = {
  resource: "platform/configuration",
  title: "Configuration",
  singular: "configuration entry",
  statusField: "status",
}

/** Configuration: a register read from the admin API. */
export function PlatformConfigurationView() {
  return <PlatformManagementBoard config={CONFIG} />
}
