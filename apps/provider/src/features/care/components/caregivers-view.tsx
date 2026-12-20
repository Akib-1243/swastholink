"use client"

import { CareBoard } from "./care-board"
import type { CareBoardConfig } from "../types/records"

const CONFIG: CareBoardConfig = {
  resource: "care-delivery/caregivers",
  title: "Caregivers",
  singular: "caregiver",
  statusField: "status",
  statusOptions: ["active", "inactive", "suspended"],
  fields: [
    { name: "fullName", label: "Full name", required: true },
    { name: "relationship", label: "Relationship" },
    { name: "phone", label: "Phone" },
  ],
}

export function CareCaregiversView() {
  return <CareBoard config={CONFIG} />
}
