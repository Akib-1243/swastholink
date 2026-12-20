"use client"

import { GovernanceBoard } from "./governance-board"
import type { GovernanceBoardConfig } from "../types/records"

const CONFIG: GovernanceBoardConfig = {
  resource: "governance/clinical-safety",
  title: "Safety",
  singular: "safety event",
  statusField: "status",
  statusOptions: ["open", "investigating", "resolved", "closed"],
  fields: [
    { name: "title", label: "Title", required: true },
    {
      name: "severity",
      label: "Severity",
      kind: "select",
      options: [
        { value: "low", label: "Low" },
        { value: "medium", label: "Medium" },
        { value: "high", label: "High" },
        { value: "critical", label: "Critical" },
      ],
    },
    { name: "description", label: "Description", kind: "textarea" },
  ],
}

export function SafetyView() {
  return <GovernanceBoard config={CONFIG} />
}
