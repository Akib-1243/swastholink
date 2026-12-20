"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/discharge-management",
  title: "Discharge",
  singular: "discharge summary",
  statusField: "status",
  statusOptions: ["draft", "pending", "approved", "discharged", "cancelled"],
  actions: [
    {
      label: "Approve",
      verb: "approve",
      when: ["pending"],
      confirm:
        "Approve this discharge summary? It becomes the handover document the next team receives, so check the summary is complete first.",
    },
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "stayId", label: "Inpatient stay ID" },
    { name: "dischargedAt", label: "Discharged at", kind: "datetime-local" },
    { name: "summary", label: "Summary", kind: "textarea" },
  ],
}

export function DischargeView() {
  return <FacilityBoard config={CONFIG} />
}
