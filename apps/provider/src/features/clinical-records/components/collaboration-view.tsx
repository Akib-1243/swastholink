"use client"

import { ClinicalBoard } from "./clinical-records-board"
import type { ClinicalBoardConfig } from "../types/records"

const CONFIG: ClinicalBoardConfig = {
  resource: "care-delivery/care-coordination",
  title: "Collaboration",
  singular: "coordination entry",
  statusField: "status",
  statusOptions: ["open", "in_progress", "resolved", "closed"],
}

export function ClinicalCollaborationView() {
  return <ClinicalBoard config={CONFIG} />
}
