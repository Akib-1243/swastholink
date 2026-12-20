"use client"

import { PharmacyBoard } from "./pharmacy-board"
import type { PharmacyBoardConfig } from "../types/records"

const CONFIG: PharmacyBoardConfig = {
  resource: "medication-management/refills",
  title: "Refills",
  singular: "refill",
  statusField: "status",
  statusOptions: [
    "requested",
    "approved",
    "dispensed",
    "rejected",
    "cancelled",
  ],
  actions: [
    { label: "Approve", verb: "approve", when: ["requested"] },
    {
      label: "Decline",
      verb: "decline",
      confirm: "Decline this refill request?",
      tone: "destructive",
      when: ["requested"],
    },
  ],
}

export function PharmacyRefillsView() {
  return <PharmacyBoard config={CONFIG} />
}
