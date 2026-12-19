"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "medical-response/response-incidents",
  title: "Incidents",
  singular: "incident",
  statusField: "status",
  statusOptions: ["open", "investigating", "resolved", "closed"],
}

/** Incidents: a register read from the admin API. */
export function OperationsIncidentsView() {
  return <OperationsBoard config={CONFIG} />
}
