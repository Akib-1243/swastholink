"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-escalations",
  title: "Escalations",
  singular: "escalation",
  statusField: "status",
  statusOptions: ["open", "acknowledged", "resolved", "closed"],
  fields: [{ name: "patientId", label: "Patient ID", required: true }, { name: "reason", label: "Reason", kind: "textarea" }],
}

export function CareEscalationsView() {
  return <CareBoard config={CONFIG} />
}
