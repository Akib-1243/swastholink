"use client"

import { ResponseBoard } from "./response-board"
import type { ResponseBoardConfig } from "../types/records"

const CONFIG: ResponseBoardConfig = {
  resource: "medical-response/fleet-management",
  title: "Fleet",
  singular: "vehicle",
  titleField: "registrationNumber",
  statusField: "status",
  statusOptions: ["available", "on_duty", "maintenance", "out_of_service"],
  fields: [
    {
      name: "registrationNumber",
      label: "Registration number",
      required: true,
    },
    { name: "vehicleType", label: "Vehicle type" },
    {
      name: "status",
      label: "Status",
      kind: "select",
      options: [
        { value: "available", label: "Available" },
        { value: "on_duty", label: "On Duty" },
        { value: "maintenance", label: "Maintenance" },
        { value: "out_of_service", label: "Out Of Service" },
      ],
    },
  ],
}

export function ResponseFleetView() {
  return <ResponseBoard config={CONFIG} />
}
