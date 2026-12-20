"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/inpatient-management",
  title: "Inpatient",
  singular: "inpatient stay",
  statusField: "status",
  statusOptions: [
    "active",
    "admitted",
    "discharged",
    "transferred",
    "cancelled",
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "wardId", label: "Ward ID" },
    { name: "bedId", label: "Bed ID" },
    { name: "admittedAt", label: "Admitted at", kind: "datetime-local" },
  ],
}

export function InpatientView() {
  return <FacilityBoard config={CONFIG} />
}
