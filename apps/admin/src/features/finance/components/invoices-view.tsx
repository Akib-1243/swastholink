"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/invoicing",
  title: "Invoices",
  singular: "invoice",
  statusField: "status",
  statusOptions: ["draft", "issued", "paid", "void", "overdue"],
}

/** Invoices: a register read from the admin API. */
export function FinanceInvoicesView() {
  return <FinanceBoard config={CONFIG} />
}
