"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/discharge-management",
  title: "Discharge",
  singular: "discharge summary",
  statusField: "status",
  statusOptions: ["draft", "pending", "approved", "discharged", "cancelled"],
  fields: [{ name: "patientId", label: "Patient ID", required: true }, { name: "stayId", label: "Inpatient stay ID" }, { name: "dischargedAt", label: "Discharged at", kind: "datetime-local" }, { name: "summary", label: "Summary", kind: "textarea" }],
}

export function DischargeView() {
  return <FacilityBoard config={CONFIG} />
}
