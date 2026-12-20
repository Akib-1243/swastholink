"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/ward-management",
  title: "Wards",
  singular: "ward",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
  fields: [
    { name: "name", label: "Ward name", required: true },
    { name: "wardType", label: "Ward type" },
    { name: "locationId", label: "Location ID" },
  ],
}

export function WardsView() {
  return <FacilityBoard config={CONFIG} />
}
