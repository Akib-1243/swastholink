"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/accounting",
  title: "Accounting",
  singular: "accounting period",
  statusField: "status",
  statusOptions: ["open", "closed"],
  actions: [
    { label: "Close", verb: "close", confirm: "Close this accounting period?" },
  ],
}

export function FinanceAccountingView() {
  return <FinanceBoard config={CONFIG} />
}
