"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/promotions",
  title: "Promotions",
  singular: "promotion",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
  fields: [
    { name: "name", label: "Name", required: true },
    { name: "discountPercent", label: "Discount percent" },
    { name: "startsOn", label: "Starts on", kind: "date" },
    { name: "endsOn", label: "Ends on", kind: "date" },
  ],
}

export function PromotionsView() {
  return <ServiceOpsBoard config={CONFIG} />
}
