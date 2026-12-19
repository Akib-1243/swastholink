"use client"

import { WorkspaceBoard } from "./workspace-board"
import type { WorkspaceBoardConfig } from "../types/records"

const CONFIG: WorkspaceBoardConfig = {
  resource: "healthcare-operations/equipment-management",
  title: "Resources",
  singular: "resource",
  statusField: "status",
  statusOptions: ["available", "in_use", "maintenance", "retired"],
}

export function WorkspaceResourcesView() {
  return <WorkspaceBoard config={CONFIG} />
}
