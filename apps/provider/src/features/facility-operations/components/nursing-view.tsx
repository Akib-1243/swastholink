"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/nursing-management",
  title: "Nursing",
  singular: "nursing note",
  statusField: "status",
  statusOptions: ["draft", "submitted", "finalized"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "note", label: "Note", kind: "textarea", required: true },
    { name: "recordedAt", label: "Recorded at", kind: "datetime-local" },
  ],
}

export function NursingView() {
  return <FacilityBoard config={CONFIG} />
}
