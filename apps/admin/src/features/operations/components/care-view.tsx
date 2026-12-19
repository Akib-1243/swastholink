"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "care-delivery/care-episodes",
  title: "Care operations",
  singular: "care episode",
  statusField: "status",
  statusOptions: ["open", "active", "closed"],
}

/** Care: a register read from the admin API. */
export function OperationsCareView() {
  return <OperationsBoard config={CONFIG} />
}
