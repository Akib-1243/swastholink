"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/ledgers",
  title: "Ledgers",
  singular: "ledger entry",
  fields: [
    { name: "account", label: "Account", required: true },
    { name: "amount", label: "Amount", required: true },
    { name: "description", label: "Description", kind: "textarea" },
  ],
}

export function FinanceLedgersView() {
  return <FinanceBoard config={CONFIG} />
}
