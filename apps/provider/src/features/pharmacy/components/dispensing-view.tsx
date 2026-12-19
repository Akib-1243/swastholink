"use client"

import { PharmacyBoard } from "./pharmacy-board"
import type { PharmacyBoardConfig } from "../types/records"

const CONFIG: PharmacyBoardConfig = {
  resource: "medication-management/medication-dispensing",
  title: "Dispensing",
  singular: "dispense record",
  statusField: "status",
  statusOptions: ["pending", "dispensed", "partially_dispensed", "cancelled"],
}

export function PharmacyDispensingView() {
  return <PharmacyBoard config={CONFIG} />
}
