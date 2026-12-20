"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/bed-management",
  title: "Beds",
  singular: "bed",
  titleField: "code",
  statusField: "status",
  statusOptions: [
    "available",
    "occupied",
    "reserved",
    "cleaning",
    "maintenance",
    "closed",
  ],
  fields: [
    { name: "code", label: "Bed code", required: true },
    { name: "wardId", label: "Ward ID" },
    { name: "bedType", label: "Bed type" },
    { name: "notes", label: "Notes", kind: "textarea" },
  ],
}

export function BedsView() {
  return <FacilityBoard config={CONFIG} />
}
