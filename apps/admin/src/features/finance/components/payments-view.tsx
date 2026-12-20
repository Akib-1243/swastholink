"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/payments",
  title: "Payments",
  singular: "payment",
  statusField: "status",
  statusOptions: [
    "pending",
    "requires_action",
    "paid",
    "failed",
    "cancelled",
    "refunded",
  ],
}

/** Payments: a register read from the admin API. */
export function FinancePaymentsView() {
  return <FinanceBoard config={CONFIG} />
}
