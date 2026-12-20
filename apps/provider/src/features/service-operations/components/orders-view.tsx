"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/orders",
  title: "Orders",
  singular: "order",
  statusField: "status",
  statusOptions: [
    "pending",
    "confirmed",
    "processing",
    "fulfilled",
    "cancelled",
  ],
  detailBase: "/orders",
}

export function OrdersView() {
  return <ServiceOpsBoard config={CONFIG} />
}
