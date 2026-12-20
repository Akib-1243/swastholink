"use client"

import { ClinicalBoard } from "./clinical-records-board"
import type { ClinicalBoardConfig } from "../types/records"

const CONFIG: ClinicalBoardConfig = {
  resource: "clinical/procedures",
  title: "Procedures",
  singular: "procedure",
  statusField: "status",
  statusOptions: ["planned", "in_progress", "completed", "cancelled"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "name", label: "Procedure name", required: true },
    { name: "performedAt", label: "Performed at", kind: "datetime-local" },
  ],
}

export function ClinicalProceduresView() {
  return <ClinicalBoard config={CONFIG} />
}
