"use client"

import { FinanceBoard } from "./finance-board"
import type { FinanceBoardConfig } from "../types/records"

const CONFIG: FinanceBoardConfig = {
  resource: "finance/refunds",
  title: "Refunds",
  singular: "refund",
  statusField: "status",
  statusOptions: ["pending", "approved", "processed", "rejected"],
  fields: [{ name: "paymentId", label: "Payment ID", required: true }, { name: "amount", label: "Amount", required: true }, { name: "reason", label: "Reason", kind: "textarea" }],
}

export function FinanceRefundsView() {
  return <FinanceBoard config={CONFIG} />
}
