"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/medication-support",
  actions: [
    { label: "Taken", verb: "take", confirm: "Record this dose as taken?" },
    {
      label: "Missed",
      verb: "miss",
      tone: "destructive",
      confirm: "Record this dose as missed?",
    },
    { label: "Skipped", verb: "skip", confirm: "Record this dose as deliberately skipped?" },
  ],
  title: "Medication support",
  singular: "medication support record",
  statusField: "status",
  statusOptions: ["pending", "active", "completed", "cancelled"],
}

export function CareMedicationSupportView() {
  return <CareBoard config={CONFIG} />
}
