"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/compensation",
  title: "Compensation",
  singular: "compensation record",
  statusField: "status",
  statusOptions: ["draft", "pending", "active", "closed"],
}

export function FinanceCompensationView() {
  return <FinanceBoard config={CONFIG} />
}
