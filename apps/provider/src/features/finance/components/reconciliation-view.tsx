"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/financial-reconciliation",
  title: "Reconciliation",
  singular: "reconciliation",
  statusField: "status",
  statusOptions: ["open", "in_progress", "closed"],
  actions: [
    { label: "Close", verb: "close", confirm: "Close this reconciliation?" },
  ],
}

export function FinanceReconciliationView() {
  return <FinanceBoard config={CONFIG} />
}
