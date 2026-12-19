"use client"

import { ServiceOpsBoard } from "./service-operations-board"
import type { ServiceOpsBoardConfig } from "../types/records"

const CONFIG: ServiceOpsBoardConfig = {
  resource: "healthcare-access/reservations",
  title: "Reservations",
  singular: "reservation",
  statusField: "status",
  statusOptions: ["pending", "confirmed", "fulfilled", "cancelled", "expired"],
}

export function ReservationsView() {
  return <ServiceOpsBoard config={CONFIG} />
}
