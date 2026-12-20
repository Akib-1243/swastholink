"use client"

import { TelemedicineBoard } from "./telemedicine-board"
import type { TelemedicineBoardConfig } from "../types/records"

const CONFIG: TelemedicineBoardConfig = {
  resource: "care-delivery/telehealth",
  title: "Telemedicine",
  singular: "telehealth consultation",
  statusField: "status",
  statusOptions: [
    "scheduled",
    "waiting",
    "in_progress",
    "completed",
    "cancelled",
  ],
  detailBase: "/telemedicine",
}

export function TelemedicineView() {
  return <TelemedicineBoard config={CONFIG} />
}
