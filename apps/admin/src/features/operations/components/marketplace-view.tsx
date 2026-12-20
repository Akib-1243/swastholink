"use client"

import { OperationsBoard } from "./operations-board"
import type { OperationsBoardConfig } from "../types/operations-records"

const CONFIG: OperationsBoardConfig = {
  resource: "healthcare-access/orders",
  title: "Marketplace orders",
  singular: "order",
  statusField: "status",
  statusOptions: [
    "pending",
    "confirmed",
    "processing",
    "fulfilled",
    "cancelled",
  ],
}

/** Marketplace: a register read from the admin API. */
export function OperationsMarketplaceView() {
  return <OperationsBoard config={CONFIG} />
}
