"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/ledgers",
  title: "Transactions",
  singular: "ledger entry",
}

/** Transactions: a register read from the admin API. */
export function FinanceTransactionsView() {
  return <FinanceBoard config={CONFIG} />
}
