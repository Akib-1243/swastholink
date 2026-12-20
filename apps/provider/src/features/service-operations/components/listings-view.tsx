"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/listings",
  title: "Listings",
  singular: "listing",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
  detailBase: "/listings",
  fields: [
    { name: "title", label: "Title", required: true },
    { name: "summary", label: "Summary", kind: "textarea" },
  ],
}

export function ListingsView() {
  return <ServiceOpsBoard config={CONFIG} />
}
