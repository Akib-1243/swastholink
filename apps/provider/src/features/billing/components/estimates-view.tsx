"use client"

import { BillingBoard } from "./billing-board"
import type { BillingBoardConfig } from "../types/records"

const CONFIG: BillingBoardConfig = {
  resource: "finance/estimates",
  title: "Estimates",
  singular: "estimate",
  statusField: "status",
  statusOptions: ["draft", "sent", "accepted", "declined", "expired"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "notes", label: "Notes", kind: "textarea" },
  ],
  actions: [{ label: "Send", verb: "send", when: ["draft"] }],
}

export function BillingEstimatesView() {
  return <BillingBoard config={CONFIG} />
}
