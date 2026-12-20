"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "clinical/care-plans",
  title: "Care plans",
  singular: "care plan",
  statusField: "status",
  statusOptions: ["draft", "active", "completed", "cancelled"],
  detailBase: "/care/plans",
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "title", label: "Title", required: true },
    { name: "summary", label: "Summary", kind: "textarea" },
  ],
}

export function CarePlansView() {
  return <CareBoard config={CONFIG} />
}
