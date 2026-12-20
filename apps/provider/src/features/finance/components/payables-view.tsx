"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/payables",
  title: "Payables",
  singular: "payable",
  statusField: "status",
  statusOptions: ["pending", "approved", "paid", "cancelled"],
  actions: [
    { label: "Approve", verb: "approve", when: ["pending"] },
    { label: "Pay", verb: "pay", when: ["approved"] },
  ],
}

export function FinancePayablesView() {
  return <FinanceBoard config={CONFIG} />
}
