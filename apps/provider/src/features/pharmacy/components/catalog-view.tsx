"use client"

import { PharmacyBoard } from "./pharmacy-board"
import type { PharmacyBoardConfig } from "../types/records"

const CONFIG: PharmacyBoardConfig = {
  resource: "medication-management/medication-catalog",
  title: "Medication catalog",
  singular: "medication",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
  fields: [
    { name: "name", label: "Name", required: true },
    { name: "genericName", label: "Generic name" },
    { name: "form", label: "Form" },
    { name: "strength", label: "Strength" },
  ],
}

export function PharmacyCatalogView() {
  return <PharmacyBoard config={CONFIG} />
}
