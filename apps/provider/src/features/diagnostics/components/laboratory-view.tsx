"use client"

import { DiagnosticsBoard } from "./diagnostics-board"
import type { DiagnosticsBoardConfig } from "../types/records"

const CONFIG: DiagnosticsBoardConfig = {
  resource: "diagnostics/laboratory",
  title: "Laboratory",
  singular: "laboratory order",
  statusField: "status",
  statusOptions: [
    "requested",
    "collected",
    "processing",
    "completed",
    "cancelled",
  ],
}

export function DiagnosticsLaboratoryView() {
  return <DiagnosticsBoard config={CONFIG} />
}
