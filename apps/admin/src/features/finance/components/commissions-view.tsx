"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/commissions",
  title: "Commissions",
  singular: "commission",
  statusField: "status",
  statusOptions: ["pending", "settled", "reversed"],
}

/** Commissions: a register read from the admin API. */
export function FinanceCommissionsView() {
  return <FinanceBoard config={CONFIG} />
}
