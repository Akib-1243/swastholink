"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/operating-room-management",
  title: "Theatre",
  singular: "theatre booking",
  statusField: "status",
  statusOptions: ["scheduled", "in_progress", "completed", "cancelled"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "procedureName", label: "Procedure", required: true },
    { name: "scheduledAt", label: "Scheduled at", kind: "datetime-local" },
  ],
}

export function TheatreView() {
  return <FacilityBoard config={CONFIG} />
}
