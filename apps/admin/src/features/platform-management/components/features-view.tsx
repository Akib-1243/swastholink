"use client"

import { PlatformManagementBoard } from "./platform-management-board"
import type { PlatformManagementBoardConfig } from "../types/platform-management-records"

const CONFIG: PlatformManagementBoardConfig = {
  resource: "platform/master-data",
  title: "Features",
  singular: "master data entry",
  statusField: "status",
  query: {"category": "feature"},
}

/** Features: a register read from the admin API. */
export function PlatformFeaturesView() {
  return <PlatformManagementBoard config={CONFIG} />
}
