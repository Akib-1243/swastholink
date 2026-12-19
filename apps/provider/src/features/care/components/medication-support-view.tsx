"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/medication-support",
  title: "Medication support",
  singular: "medication support record",
  statusField: "status",
  statusOptions: ["pending", "active", "completed", "cancelled"],
}

export function CareMedicationSupportView() {
  return <CareBoard config={CONFIG} />
}
