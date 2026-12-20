"use client"

import { DiagnosticsBoard } from "./diagnostics-board"
import type { DiagnosticsBoardConfig } from "../types/records"

const CONFIG: DiagnosticsBoardConfig = {
  resource: "diagnostics/imaging",
  title: "Imaging",
  singular: "imaging study",
  statusField: "status",
  statusOptions: [
    "requested",
    "scheduled",
    "in_progress",
    "completed",
    "cancelled",
  ],
}

export function DiagnosticsImagingView() {
  return <DiagnosticsBoard config={CONFIG} />
}
