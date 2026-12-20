"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/transfer-management",
  title: "Transfers",
  singular: "transfer",
  statusField: "status",
  statusOptions: [
    "requested",
    "approved",
    "in_transit",
    "completed",
    "cancelled",
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "toLocationId", label: "Destination location" },
    { name: "reason", label: "Reason", kind: "textarea" },
  ],
}

export function TransfersView() {
  return <FacilityBoard config={CONFIG} />
}
