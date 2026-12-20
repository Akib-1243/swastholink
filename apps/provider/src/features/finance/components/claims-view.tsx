"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/claims",
  title: "Claims",
  singular: "claim",
  statusField: "status",
  statusOptions: [
    "draft",
    "submitted",
    "under_review",
    "approved",
    "rejected",
    "paid",
  ],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "amount", label: "Amount", required: true },
    { name: "notes", label: "Notes", kind: "textarea" },
  ],
  actions: [
    { label: "Submit", verb: "submit", when: ["draft"] },
    { label: "Review", verb: "review", when: ["submitted", "under_review"] },
  ],
}

export function FinanceClaimsView() {
  return <FinanceBoard config={CONFIG} />
}
