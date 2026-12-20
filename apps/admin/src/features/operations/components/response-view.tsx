"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "medical-response/active-responses",
  title: "Response operations",
  singular: "active response",
  statusField: "status",
  statusOptions: [
    "dispatched",
    "en_route",
    "on_scene",
    "transporting",
    "completed",
    "cancelled",
  ],
}

/** Response: a register read from the admin API. */
export function OperationsResponseView() {
  return <OperationsBoard config={CONFIG} />
}
