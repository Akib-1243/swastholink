"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "personal-health/health-monitoring",
  title: "Monitoring",
  singular: "monitoring reading",
  searchable: false,
}

export function CareMonitoringView() {
  return <CareBoard config={CONFIG} />
}
