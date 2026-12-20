"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/admission-management",
  title: "Admissions",
  singular: "admission",
  statusField: "status",
  statusOptions: ["pending", "requested", "active", "discharged", "cancelled"],
  detailBase: "/admissions",
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "wardId", label: "Ward ID" },
    { name: "bedId", label: "Bed ID" },
    { name: "admittedAt", label: "Admitted at", kind: "datetime-local" },
    { name: "reason", label: "Reason", kind: "textarea" },
  ],
  actions: [
    {
      label: "Cancel",
      verb: "cancel",
      confirm: "Cancel this admission?",
      tone: "destructive",
      when: ["pending", "requested"],
    },
  ],
}

export function AdmissionsView() {
  return <FacilityBoard config={CONFIG} />
}
