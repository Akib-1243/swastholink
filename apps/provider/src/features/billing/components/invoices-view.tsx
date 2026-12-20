"use client"

import { BillingBoard } from "./billing-board"
import type { BillingBoardConfig } from "../types/records"

const CONFIG: BillingBoardConfig = {
  resource: "finance/invoicing",
  title: "Invoices",
  singular: "invoice",
  statusField: "status",
  statusOptions: ["draft", "issued", "paid", "void", "overdue"],
  detailBase: "/billing/invoices",
  actions: [
    { label: "Issue", verb: "issue", when: ["draft"] },
    {
      label: "Void",
      verb: "void",
      confirm: "Void this invoice?",
      tone: "destructive",
    },
  ],
}

export function BillingInvoicesView() {
  return <BillingBoard config={CONFIG} />
}
