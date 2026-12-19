"use client"

import { DiagnosticsBoard } from "./diagnostics-board"
import type { DiagnosticsBoardConfig } from "../types/records"

const CONFIG: DiagnosticsBoardConfig = {
  resource: "diagnostics/diagnostic-processing",
  title: "Processing",
  singular: "processing job",
  statusField: "status",
  statusOptions: ["queued", "in_progress", "completed", "failed"],
}

export function DiagnosticsProcessingView() {
  return <DiagnosticsBoard config={CONFIG} />
}
