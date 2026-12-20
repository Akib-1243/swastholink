"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/outpatient-management",
  title: "Outpatient",
  singular: "outpatient visit",
  statusField: "status",
  statusOptions: [
    "scheduled",
    "in_progress",
    "completed",
    "cancelled",
    "no_show",
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "visitDate", label: "Visit date", kind: "date" },
    { name: "reason", label: "Reason", kind: "textarea" },
  ],
}

export function OutpatientView() {
  return <FacilityBoard config={CONFIG} />
}
