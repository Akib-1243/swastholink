"use client"

import { WorkspaceBoard } from "./workspace-board"
import type { WorkspaceBoardConfig } from "../types/records"

const CONFIG: WorkspaceBoardConfig = {
  resource: "service-catalog",
  title: "Services",
  singular: "service",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
  fields: [
    { name: "name", label: "Service name", required: true },
    { name: "description", label: "Description", kind: "textarea" },
  ],
}

export function WorkspaceServicesView() {
  return <WorkspaceBoard config={CONFIG} />
}
