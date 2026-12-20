"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/availability",
  title: "Availability",
  singular: "availability window",
  statusField: "status",
  statusOptions: ["available", "full", "closed"],
  fields: [
    { name: "serviceId", label: "Service ID", required: true },
    {
      name: "dayOfWeek",
      label: "Day of week",
      kind: "select",
      options: [
        { value: "saturday", label: "Saturday" },
        { value: "sunday", label: "Sunday" },
        { value: "monday", label: "Monday" },
        { value: "tuesday", label: "Tuesday" },
        { value: "wednesday", label: "Wednesday" },
        { value: "thursday", label: "Thursday" },
        { value: "friday", label: "Friday" },
      ],
    },
    { name: "startsAt", label: "Starts at", kind: "datetime-local" },
    { name: "endsAt", label: "Ends at", kind: "datetime-local" },
  ],
}

export function AvailabilityView() {
  return <ServiceOpsBoard config={CONFIG} />
}
