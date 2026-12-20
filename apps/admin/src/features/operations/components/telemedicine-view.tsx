"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "care-delivery/telehealth",
  title: "Telemedicine",
  singular: "telehealth session",
  statusField: "status",
  statusOptions: [
    "scheduled",
    "waiting",
    "in_progress",
    "completed",
    "cancelled",
  ],
}

/** Telemedicine: a register read from the admin API. */
export function OperationsTelemedicineView() {
  return <OperationsBoard config={CONFIG} />
}
