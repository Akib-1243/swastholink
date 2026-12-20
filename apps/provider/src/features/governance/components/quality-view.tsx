"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/quality-management",
  title: "Quality",
  singular: "quality record",
  statusField: "status",
  statusOptions: ["open", "in_progress", "closed"],
  fields: [
    { name: "title", label: "Title", required: true },
    { name: "description", label: "Description", kind: "textarea" },
  ],
}

export function QualityView() {
  return <GovernanceBoard config={CONFIG} />
}
