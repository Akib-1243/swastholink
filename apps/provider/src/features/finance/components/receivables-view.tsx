"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/receivables",
  title: "Receivables",
  singular: "receivable",
  statusField: "status",
  statusOptions: ["open", "partial", "paid", "overdue", "cancelled"],
  fields: [
    { name: "patientId", label: "Patient ID", required: true },
    { name: "amount", label: "Amount", required: true },
    { name: "dueOn", label: "Due on", kind: "date" },
  ],
}

export function FinanceReceivablesView() {
  return <FinanceBoard config={CONFIG} />
}
