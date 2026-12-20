"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/offerings",
  title: "Offerings",
  singular: "offering",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
  detailBase: "/offerings",
  fields: [
    { name: "name", label: "Name", required: true },
    { name: "serviceId", label: "Service ID" },
    { name: "description", label: "Description", kind: "textarea" },
  ],
}

export function OfferingsView() {
  return <ServiceOpsBoard config={CONFIG} />
}
