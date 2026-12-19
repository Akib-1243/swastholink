"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/coverage",
  title: "Coverage",
  singular: "coverage record",
  statusField: "status",
  statusOptions: ["pending", "active", "expired", "cancelled"],
}

export function FinanceCoverageView() {
  return <FinanceBoard config={CONFIG} />
}
