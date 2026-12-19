"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/care-transitions",
  title: "Transitions",
  singular: "transition",
  statusField: "status",
  statusOptions: ["planned", "in_progress", "completed", "cancelled"],
}

export function CareTransitionsView() {
  return <CareBoard config={CONFIG} />
}
