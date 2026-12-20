"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/emergency-management",
  title: "Emergency",
  singular: "emergency visit",
  statusField: "status",
  statusOptions: [
    "triage",
    "pending",
    "in_progress",
    "admitted",
    "discharged",
    "closed",
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    {
      name: "triageLevel",
      label: "Triage level",
      kind: "select",
      options: [
        { value: "immediate", label: "Immediate" },
        { value: "urgent", label: "Urgent" },
        { value: "delayed", label: "Delayed" },
        { value: "minor", label: "Minor" },
      ],
    },
    { name: "chiefComplaint", label: "Chief complaint", kind: "textarea" },
  ],
}

export function EmergencyView() {
  return <FacilityBoard config={CONFIG} />
}
