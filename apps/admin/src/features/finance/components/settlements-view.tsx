"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/settlements",
  title: "Settlements",
  singular: "settlement",
  statusField: "status",
  statusOptions: ["pending", "received", "reconciled", "cancelled"],
}

/** Settlements: a register read from the admin API. */
export function FinanceSettlementsView() {
  return <FinanceBoard config={CONFIG} />
}
