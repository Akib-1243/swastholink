"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-escalations",
  actions: [
    {
      label: "Acknowledge",
      verb: "acknowledge",
      when: ["open"],
      confirm: "Acknowledge this escalation? The care team will see that someone is handling it.",
    },
    {
      label: "Resolve",
      verb: "resolve",
      when: ["acknowledged"],
      confirm: "Mark this escalation resolved? It stays in the record with who closed it.",
    },
  ],
  title: "Escalations",
  singular: "escalation",
  statusField: "status",
  statusOptions: ["open", "acknowledged", "resolved", "closed"],
  fields: [{ name: "patientId", label: "Patient ID", required: true }, { name: "reason", label: "Reason", kind: "textarea" }],
}

export function CareEscalationsView() {
  return <CareBoard config={CONFIG} />
}
