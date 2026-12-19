"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/fulfillment",
  title: "Fulfillment",
  singular: "fulfillment",
  statusField: "status",
  statusOptions: ["pending", "in_progress", "fulfilled", "cancelled"],
}

export function FulfillmentView() {
  return <ServiceOpsBoard config={CONFIG} />
}
