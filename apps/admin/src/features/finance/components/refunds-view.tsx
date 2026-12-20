"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/finance-records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/refunds",
  title: "Refunds",
  singular: "refund",
  statusField: "status",
  statusOptions: [
    "requested",
    "approved",
    "processing",
    "succeeded",
    "failed",
    "declined",
  ],
  actions: [
    {
      label: "Approve",
      verb: "approve",
      when: ["requested"],
      confirm:
        "Approve this refund? It may then be paid back. The amount was checked against the payment when it was requested.",
    },
    {
      label: "Decline",
      verb: "decline",
      when: ["requested"],
      tone: "destructive",
      confirm:
        "Decline this refund request? Nothing is paid back and the reason stays on the record.",
    },
    {
      label: "Complete refund",
      verb: "complete",
      when: ["approved", "processing"],
      confirm:
        "Mark this refund as paid back? The refund becomes succeeded and cannot be changed again.",
    },
  ],
}

/** Refunds: a register read from the admin API, with approval and the completion step. */
export function FinanceRefundsView() {
  return <FinanceBoard config={CONFIG} />
}
