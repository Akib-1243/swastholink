"use client"

import { BillingBoard } from "./billing-board"
import type { BillingBoardConfig } from "../types/records"

const CONFIG: BillingBoardConfig = {
  resource: "finance/charges",
  title: "Charges",
  singular: "charge",
  statusField: "status",
  statusOptions: ["pending", "posted", "void"],
  fields: [
    { name: "description", label: "Description", required: true },
    { name: "amount", label: "Amount", required: true },
    { name: "patientId", label: "Patient ID" },
  ],
  actions: [
    {
      label: "Void",
      verb: "void",
      confirm: "Void this charge?",
      tone: "destructive",
    },
  ],
}

export function BillingChargesView() {
  return <BillingBoard config={CONFIG} />
}
