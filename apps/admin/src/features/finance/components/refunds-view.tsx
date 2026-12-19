"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/refunds",
  title: "Refunds",
  singular: "refund",
  statusField: "status",
  statusOptions: ["pending", "approved", "declined", "processed"],
}

/** Refunds: a register read from the admin API. */
export function FinanceRefundsView() {
  return <FinanceBoard config={CONFIG} />
}
