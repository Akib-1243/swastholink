"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/critical-care",
  title: "Critical care",
  singular: "critical care stay",
  statusField: "status",
  statusOptions: ["active", "stable", "critical", "discharged", "closed"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "unit", label: "Unit" },
    {
      name: "acuity",
      label: "Acuity",
      kind: "select",
      options: [
        { value: "stable", label: "Stable" },
        { value: "critical", label: "Critical" },
        { value: "guarded", label: "Guarded" },
      ],
    },
  ],
}

export function CriticalCareView() {
  return <FacilityBoard config={CONFIG} />
}
