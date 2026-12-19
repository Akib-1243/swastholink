"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/reviews",
  title: "Reviews",
  singular: "review",
  statusField: "status",
  statusOptions: ["pending", "published", "hidden"],
}

export function ReviewsView() {
  return <ServiceOpsBoard config={CONFIG} />
}
