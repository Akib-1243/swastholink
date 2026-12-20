"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-enrollment",
  actions: [
    {
      label: "Complete",
      verb: "complete",
      confirm: "Mark this enrolment complete?",
    },
  ],
  title: "Enrollment",
  singular: "enrollment",
  statusField: "status",
  statusOptions: ["pending", "active", "completed", "cancelled"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "programId", label: "Program ID" },
  ],
}

export function CareEnrollmentView() {
  return <CareBoard config={CONFIG} />
}
