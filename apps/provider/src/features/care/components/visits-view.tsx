"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-visits",
  title: "Care visits",
  singular: "care visit",
  statusField: "status",
  statusOptions: ["scheduled", "in_progress", "completed", "cancelled", "missed"],
  fields: [{ name: "patientId", label: "Patient ID", required: true }, { name: "scheduledAt", label: "Scheduled at", kind: "datetime-local" }, { name: "notes", label: "Notes", kind: "textarea" }],
}

export function CareVisitsView() {
  return <CareBoard config={CONFIG} />
}
