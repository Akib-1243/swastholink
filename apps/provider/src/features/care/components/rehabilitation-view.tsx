"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/rehabilitation",
  title: "Rehabilitation",
  singular: "rehabilitation plan",
  statusField: "status",
  statusOptions: ["draft", "active", "completed", "cancelled"],
}

export function CareRehabilitationView() {
  return <CareBoard config={CONFIG} />
}
