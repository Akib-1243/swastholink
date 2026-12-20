"use client"

import { FacilityBoard } from "./facility-operations-board"
import type { FacilityBoardConfig } from "../types/records"

const CONFIG: FacilityBoardConfig = {
  resource: "healthcare-operations/blood-services",
  title: "Blood services",
  singular: "blood service record",
  statusField: "status",
  statusOptions: [
    "pending",
    "screening",
    "available",
    "reserved",
    "issued",
    "discarded",
  ],
  fields: [
    {
      name: "bloodGroup",
      label: "Blood group",
      kind: "select",
      options: [
        { value: "A+", label: "A+" },
        { value: "A-", label: "A" },
        { value: "B+", label: "B+" },
        { value: "B-", label: "B" },
        { value: "AB+", label: "AB+" },
        { value: "AB-", label: "AB" },
        { value: "O+", label: "O+" },
        { value: "O-", label: "O" },
      ],
    },
    { name: "units", label: "Units" },
    { name: "donorReference", label: "Donor reference" },
  ],
}

export function BloodServicesView() {
  return <FacilityBoard config={CONFIG} />
}
