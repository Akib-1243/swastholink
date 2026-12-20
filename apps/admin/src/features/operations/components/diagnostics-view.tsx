"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "diagnostic-orders",
  title: "Diagnostic operations",
  singular: "diagnostic order",
  statusField: "status",
  statusOptions: [
    "requested",
    "collected",
    "processing",
    "completed",
    "cancelled",
  ],
}

/** Diagnostics: a register read from the admin API. */
export function OperationsDiagnosticsView() {
  return <OperationsBoard config={CONFIG} />
}
