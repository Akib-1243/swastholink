"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/settlements",
  title: "Settlements",
  singular: "settlement",
  statusField: "status",
  statusOptions: ["pending", "received", "reconciled", "cancelled"],
  actions: [
    { label: "Receive", verb: "receive", when: ["pending"] },
    { label: "Reconcile", verb: "reconcile", when: ["received"] },
  ],
}

export function FinanceSettlementsView() {
  return <FinanceBoard config={CONFIG} />
}
