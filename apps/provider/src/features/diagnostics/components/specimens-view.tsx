"use client"

import { DiagnosticsBoard } from "./diagnostics-board"
import type { DiagnosticsBoardConfig } from "../types/records"

const CONFIG: DiagnosticsBoardConfig = {
  resource: "diagnostics/specimen-management",
  title: "Specimens",
  singular: "specimen",
  statusField: "status",
  statusOptions: [
    "collected",
    "received",
    "processing",
    "stored",
    "rejected",
    "discarded",
  ],
  fields: [
    { name: "specimenType", label: "Specimen type", required: true },
    { name: "patientId", label: "Patient ID" },
    { name: "collectedAt", label: "Collected at", kind: "datetime-local" },
  ],
}

export function DiagnosticsSpecimensView() {
  return <DiagnosticsBoard config={CONFIG} />
}
